<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\View;

class Seller extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'country', 'store_name', 'email', 'profile_picture', 'discord_username', 'telegram_username', 'owns_team', 'team_name', 'works_for_supplier_id'
    ];

    protected $appends = ['full_name', 'profile_picture_path'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderClaims()
    {
        return $this->hasMany(OrderClaim::class);
    }

    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_claims');
    }

    public function teamMembers()
    {
        return $this->hasMany(Seller::class, 'works_for_supplier_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Seller::class, 'works_for_supplier_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getProfilePicturePathAttribute()
    {
        return $this->profile_picture ? asset("/storage/$this->profile_picture") : asset('images/logo-small.svg');
    }

    public function setWorksForSupplierIdAttribute($value)
    {
        if ($this->owns_team) {
            $this->attributes['works_for_supplier_id'] = null;
        } else {
            $this->attributes['works_for_supplier_id'] = $value;
        }
    }

    public function payoutSettings()
    {
        return $this->hasOne(SellerPayoutSettings::class);
    }

    public function unreadMessages()
    {
        return $this->messages()->whereNull('read_at')->whereNotNull('customer_id');
    }


    protected static function booted()
    {
        static::creating(function ($seller) {

            // if (App::runningInConsole()) {
            //  return;
            //}

            if (!$seller->user_id) {
                User::setCreatingFromSeller(true);

                $user = User::create([
                    'name' => $seller->first_name . ' ' . $seller->last_name,
                    'email' => $seller->email,
                    'password' => bcrypt('default_password'),
                    'is_admin' => 0
                ]);

                $user->assignRole('seller');

                User::setCreatingFromSeller(false);

                $seller->user_id = $user->id;


            }

            if (Auth::check()) {
                $userId = Auth::id();
                $currentSeller = Seller::where('user_id', $userId)->first();

                if ($currentSeller) {
                    $seller->works_for_supplier_id = $currentSeller->id;
                    $seller->team_name = $currentSeller->team_name;
                }
            }
            $teamName = $seller->team_name ?? ($seller->works_for_supplier_id ? Seller::where('id', $seller->works_for_supplier_id)->value('team_name') : '');
            $template = $seller->works_for_supplier_id ? 'Invitation To Join A Team' : 'Inviting A New Seller';
            $subject = "DemoSuite Platform: " . ($seller->works_for_supplier_id ? "Invitation to {$seller->first_name}'s team" : 'Inviting A New Seller');

            if ($seller->email) {
                try {
                    $seller->sendInvitedEmail($seller->first_name, $template, $teamName, $subject);
                } catch (\Throwable $e) {
                    Log::error('Issue with sending email: ' . $e->getMessage());
                }
            }
        });

        static::created(function ($seller) {
            $seller->payoutSettings()->create([
                'currency' => 'USD',
            ]);
        });
    }

    public function sendInvitedEmail($sellerName, $template, $teamName, $subject)
    {
        $selectedTemplate = EmailTemplate::where('email_subject', $template)->first();

        if (!$selectedTemplate) {
            return;
        }

        $placeholdersDB = EmailPlaceholder::where('email_template_id', $selectedTemplate->id)->pluck('placeholder_code')->toArray();

        $existingReset = DB::table('password_resets')->where('email', $this->email)->first();

        if ($existingReset && now()->diffInMinutes($existingReset->created_at) < 15) {
            return;
        }

        $token = Str::random(60);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $this->email],
            ['token' => $token, 'created_at' => now()]
        );

        $setPassLink = url('/set-new-seller-password?token=' . $token . '&email=' . urlencode($this->email));

        $mergedData = [
            'sellerName' => $sellerName,
            'teamName' => $teamName,
            'setPassLink' => $setPassLink,
            'logo' => asset('/images/product-default-logo.jpg'),
            'title' => $selectedTemplate->email_subject,
        ];

        $placeholders = [];

        foreach ($placeholdersDB as $placeholder) {
            $key = trim(str_replace(['{{', '}}'], '', $placeholder));
            $placeholders[$placeholder] = $mergedData[$key] ?? '';
        }

        $fullHtmlContent = $selectedTemplate->html_heading . $selectedTemplate->html_main_section . $selectedTemplate->html_bottom_section;
        $htmlContent = str_replace(array_keys($placeholders), array_values($placeholders), $fullHtmlContent);

        try {
            $smtpAccount = SmtpAccount::first();
            if (!$smtpAccount) {
                return;
            }

            $emailService = new EmailService($smtpAccount);
            $emailService->dispatchEmail(
                to: $this->email,
                subject: $subject,
                body: $htmlContent,
                invoicePath: null
            );
        } catch (\Throwable $e) {
            Log::error('Email sending failed: ' . $e->getMessage());
        }
    }
}
