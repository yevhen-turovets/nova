<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use App\Services\EmailService;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens, SoftDeletes;

    protected static bool $creating_from_seller = false;
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];
    protected $appends = ['full_name', 'profile_picture_path'];
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public static function isCreatingFromSeller(): bool
    {
        return self::$creating_from_seller;
    }

    public static function setCreatingFromSeller(bool $value)
    {
        self::$creating_from_seller = $value;
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isSuperAdmin()
    {
        return $this->hasRole('super-admin');
    }

    public function isAdmin()
    {
        return $this->hasAnyRole(['admin', 'super-admin']);
    }

    public function isDefaultAdmin()
    {
        return $this->hasRole('admin');
    }

    public function seller()
    {
        return $this->hasOne(Seller::class);
    }

    public function brands()
    {
        return $this->hasMany(Brand::class, 'admin_id');
    }

    public function getFullNameAttribute()
    {
        return $this->isSeller() ? $this->seller?->full_name : $this->name;
    }

    public function isSeller()
    {
        return $this->hasRole('seller');
    }

    public function getProfilePicturePathAttribute()
    {
        return $this->isSeller() ? $this->seller->profile_picture_path : asset('images/logo-small.svg');
    }

    public function sendInvitedEmail($adminName, $email)
    {
        $user = Auth::user();
        $selectedTemplate = EmailTemplate::where('email_subject', 'Inviting A New Admin')->first();
        $placeholdersDB = EmailPlaceholder::where('email_template_id', $selectedTemplate->id)->pluck('placeholder_code')->toArray();

        $existingReset = DB::table('password_resets')
            ->where('email', $email)
            ->first();

        $brands = Brand::all();

        if (!$user->is_superadmin) {
            $brands = Brand::where('admin_id', $user->id)->get();
        }

        $brandData = Session::get('selected_brand');

        if ($brandData && is_int($brandData)) {
            $brandData = Brand::find($brandData);
        }

        if (!$user->is_superadmin && !$brandData && $brands->isNotEmpty()) {
            $brandData = $brands->first();
        }

        if ($existingReset && now()->diffInMinutes($existingReset->created_at) < 15) {
            return;
        }

        $token = Str::random(60);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $email],
            ['token' => $token, 'created_at' => now()]
        );

        $setPassLink = url('/reset-password?token=' . $token . '&email=' . urlencode($email));

        $mergedData = [
            'adminName' => $adminName,
            'setPassLink' => $setPassLink,
            'logo' => $brandData ? $brandData->logo : asset('/images/product-default-logo.jpg'),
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
                to: $email,
                subject: "DemoSuite Platform: Inviting A New Admin",
                body: $htmlContent,
                invoicePath: null
            );
        } catch (\Throwable $e) {
            //
        }
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
