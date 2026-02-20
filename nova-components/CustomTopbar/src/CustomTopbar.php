<?php

namespace Webdeva\CustomTopbar;

use Illuminate\Http\Request;
use Laravel\Nova\Menu\MenuSection;
use Laravel\Nova\Nova;
use Laravel\Nova\Tool;

use App\Models\Brand;
use App\Models\Seller;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;


class CustomTopbar extends Tool
{
    /**
     * Perform any tasks that need to happen when the tool is booted.
     *
     * @return void
     */
    public function boot()
    {

        Nova::script('custom-topbar', __DIR__ . '/../dist/js/tool.js');
        Nova::style('custom-topbar', __DIR__ . '/../dist/css/tool.css');
        $selectedBrandId = session('selected_brand');

        $user = Auth::user()->load('seller');
        $isSeller = $user->roles->contains('name', 'seller');

        $brands = Brand::all();

        if (!$user->is_superadmin) {
            $brands = $user->brands;
        }

        $newBrand = [];
        foreach ($brands as $brand) {
            $logoUrl = $brand->logo_small;
            $newBrand[] = array('name' => $brand->business_name, 'path' => '/set-brand/' . $brand->id, 'logo' => $logoUrl, 'id' => $brand->id);
        }

        $currentBrand = Session::get('selected_brand');
        $isSubSeller = Seller::where('user_id', $user->id)->value('owns_team') == 0;

        if (!$user->is_superadmin && !$isSeller && !$currentBrand && $brands->isNotEmpty()) {
            $currentBrand = $brands->first()->id;
            session(['selected_brand' => $currentBrand]);
        }

        Nova::provideToScript([
            'customData' => [
                'brand' => $newBrand,
                'currentBrand' => $currentBrand,
                'sidebar' => $this->menus(),
                'currentUser' => $user,
                'seller_sidebar' => $this->seller_menus(),
                'is_sub_seller' => $isSubSeller,
                'admin_sidebar' => $this->adminMenu(),
                'admin_without_brand' => $this->adminWithoutBrand()
            ],
        ]);
    }

    /**
     * Build the menu that renders the navigation links for the tool.
     *
     * @param \Illuminate\Http\Request $request
     * @return mixed
     */
    public function menu(Request $request)
    {
        return MenuSection::make('Custom Topbar')
            ->path('/custom-topbar')
            ->icon('server');
    }

    public function navigation()
    {
        return [
            \Laravel\Nova\Menu\MenuItem::make('My Custom Tool')
                ->path('/custom-tool')
                ->icon('chart-bar'), // Optional icon
        ];
    }

    public function withToolbar()
    {
        return function (NovaTool $tool) {
            $tool->addButton('Change Country', 'change-country', function () {
                // Your code here
            });
        };
    }

    public function menus()
    {
        $sidebarItems = [
            [
                "title" => "Dashboard",
                "items" => [
                    ["label" => "Overview", "icon" => "ChartBarIcon", "linkTo" => "/dashboards/main"],
                    ["label" => "Statistics", "icon" => "ChartPieIcon", "linkTo" => "/dashboards/statistics"],
                    ["isSpacer" => true],
                    ["label" => "Orders", "icon" => "ShoppingBagIcon", "linkTo" => "/resources/orders"],
                    ["label" => "Customers", "icon" => "UserGroupIcon", "linkTo" => "/resources/customers"]
                ]
            ],
            [
                "title" => "Store Management",
                "items" => [
                    ["label" => "Products", "icon" => "CubeIcon", "linkTo" => "/resources/products"],
                    ["label" => "Categories", "icon" => "SquaresPlusIcon", "linkTo" => "/resources/categories"],
                    ["label" => "Customizations", "icon" => "SparklesIcon", "linkTo" => "/resources/customisation-forms"],
                    [
                        "label" => "Other",
                        "icon" => "EllipsisHorizontalCircleIcon",
                        "hasDropdown" => true,
                        "sectionKey" => "other",
                        "subItems" => [
                            ["label" => "Invoices", "icon" => "CurrencyDollarIcon", "linkTo" => "/resources/invoices"],
                            [
                                "label" => "Payment Methods",
                                "icon" => "CreditCardIcon",
                                "linkTo" => "/resources/payment-methods"
                            ],
                            ["label" => "Delivery Methods", "icon" => "TruckIcon", "linkTo" => "/resources/delivery-methods"],
                            ["label" => "Stock", "icon" => "CubeIcon", "linkTo" => "/resources/stocks"],
                        ]
                    ]
                ]
            ],
            [
                "title" => "Marketing",
                "items" => [
                    ["label" => "Email Templates", "icon" => "EnvelopeIcon", "linkTo" => "/resources/email-templates"],
                    ["label" => "Promotions", "icon" => "ReceiptPercentIcon", "linkTo" => "/resources/promo-codes"],
                ]
            ],
            [
                "title" => "",
                "items" => [
                    [
                        "label" => "Store Settings",
                        "icon" => "Cog6ToothIcon",
                        "hasDropdown" => true,
                        "sectionKey" => "storeSettings",
                        "subItems" => [
                            [
                                "label" => "Store Information",
                                "icon" => "ChartBarIcon",
                                "linkTo" => "/store-information",
                                "external" => true
                            ],
                            [
                                "label" => "Organizations",
                                "icon" => "ChartBarIcon",
                                "linkTo" => "/resources/brands"
                            ],
                            [
                                "label" => "Admins",
                                "icon" => "UserGroupIcon",
                                "linkTo" => "/resources/admins"
                            ],
                            [
                                "label" => "Sellers",
                                "icon" => "UserGroupIcon",
                                "linkTo" => "/resources/sellers"
                            ],
                            [
                                "label" => "Countries",
                                "icon" => "GlobeAltIcon",
                                "linkTo" => "/resources/countries"
                            ],
                            [
                                "label" => "Cities",
                                "icon" => "GlobeAltIcon",
                                "linkTo" => "/resources/cities"
                            ],
                            [
                                "label" => "Tax Classes",
                                "icon" => "ScaleIcon",
                                "linkTo" => "/resources/tax-classes"
                            ],
                            [
                                "label" => "Order Statuses",
                                "icon" => "ReceiptPercentIcon",
                                "linkTo" => "/resources/order-statuses"
                            ],
                            [
                                "label" => "SMTP Accounts",
                                "icon" => "EnvelopeIcon",
                                "linkTo" => "/resources/smtp-accounts"
                            ],
                            [
                                "label" => "Payment Providers",
                                "icon" => "CreditCardIcon",
                                "linkTo" => "/resources/payment-providers"
                            ],

                            [
                                "label" => "Payments",
                                "icon" => "CurrencyDollarIcon",
                                "linkTo" => "/resources/payments"
                            ],
                            [
                                "label" => "Diagnostics Logs",
                                "icon" => "ShieldCheckIcon",
                                "linkTo" => "/resources/diagnostics-logs"
                            ],
                            // [
                            //     "label" => "Roles",
                            //     "icon" => "UserCircleIcon",
                            //     "linkTo" => "/resources/roles"
                            // ],
                            // [
                            //     "label" => "Permissions",
                            //     "icon" => "ShieldCheckIcon",
                            //     "linkTo" => "/resources/permissions"
                            // ],
                            [
                                "label" => "Seller Payout Transactions",
                                "icon" => "WalletIcon",
                                "linkTo" => "/resources/seller-transactions"
                            ]
                        ]
                    ]
                ]
            ],
            [
                "title" => "Administration",
                "icon" => "UserIcon",
                "collapsable" => true,
                "items" => [
                    ["label" => "API Keys", "icon" => "LockClosedIcon", "linkTo" => "/resources/api-key-resources"],
                ]
            ]
        ];

        return $sidebarItems;
    }

    public function seller_menus()
    {
        $sellerUnreadMessagesCount = auth()->user()->isSeller() ? auth()->user()?->seller?->unreadMessages()->count() : 0;

        $sidebarItems = [
            [
                "title" => "Dashboard",
                "items" => [
                    ["label" => "Orders", "icon" => "TagIcon", "linkTo" => "/dashboards/seller-order-overview"],
                    ["label" => "Messages", "icon" => "ChatBubbleOvalLeftEllipsisIcon", "linkTo" => "/dashboards/seller-order-messages", 'count_value' => $sellerUnreadMessagesCount],
                    ["label" => "Balance", "icon" => "WalletIcon", "linkTo" => "/dashboards/seller-balance"],
                    ["label" => "Settings",
                        "icon" => "Cog6ToothIcon",
                        "hasDropdown" => true,
                        "sectionKey" => "settings",
                        "subItems" => [
                            [
                                "label" => "Seller Information",
                                "icon" => "BuildingStorefrontIcon",
                                "linkTo" => "/my-seller-profile",
                                "external" => true,
                            ],
                            [
                                "label" => "Team",
                                "icon" => "UserGroupIcon",
                                "linkTo" => "/resources/team-members"
                            ],
                            [
                                "label" => "Payout Settings",
                                "icon" => "WalletIcon",
                                "linkTo" => "/payout-settings",
                                "external" => true,
                            ]
                        ]
                    ]
                ]
            ]
        ];

        return $sidebarItems;
    }

    public function adminMenu()
    {
        $sidebarItems = [
            [
                "title" => "Dashboard",
                "items" => [
                    ["label" => "Overview", "icon" => "ChartBarIcon", "linkTo" => "/dashboards/main"],
                    ["label" => "Statistics", "icon" => "ChartPieIcon", "linkTo" => "/dashboards/statistics"],
                    ["isSpacer" => true],
                    ["label" => "Orders", "icon" => "ShoppingBagIcon", "linkTo" => "/resources/orders"],
                    ["label" => "Customers", "icon" => "UserGroupIcon", "linkTo" => "/resources/customers"]
                ]
            ],
            [
                "title" => "Store Management",
                "items" => [
                    ["label" => "Products", "icon" => "CubeIcon", "linkTo" => "/resources/products"],
                    ["label" => "Categories", "icon" => "SquaresPlusIcon", "linkTo" => "/resources/categories"],
                    ["label" => "Customizations", "icon" => "SparklesIcon", "linkTo" => "/resources/customisation-forms"],
                    [
                        "label" => "Other",
                        "icon" => "EllipsisHorizontalCircleIcon",
                        "hasDropdown" => true,
                        "sectionKey" => "other",
                        "subItems" => [
                            ["label" => "Invoices", "icon" => "CurrencyDollarIcon", "linkTo" => "/resources/invoices"],
                            [
                                "label" => "Payment Methods",
                                "icon" => "CreditCardIcon",
                                "linkTo" => "/resources/payment-methods"
                            ],
                            ["label" => "Delivery Methods", "icon" => "TruckIcon", "linkTo" => "/resources/delivery-methods"],
                            ["label" => "Stock", "icon" => "CubeIcon", "linkTo" => "/resources/stocks"],
                        ]
                    ]
                ]
            ],
            [
                "title" => "Marketing",
                "items" => [
                    ["label" => "Email Templates", "icon" => "EnvelopeIcon", "linkTo" => "/resources/email-templates"],
                    ["label" => "Promotions", "icon" => "ReceiptPercentIcon", "linkTo" => "/resources/promo-codes"],
                ]
            ],
            [
                "title" => "",
                "items" => [
                    [
                        "label" => "Store Settings",
                        "icon" => "Cog6ToothIcon",
                        "hasDropdown" => true,
                        "sectionKey" => "storeSettings",
                        "subItems" => [
                            [
                                "label" => "Organizations",
                                "icon" => "ChartBarIcon",
                                "linkTo" => "/resources/brands"
                            ],
                            [
                                "label" => "SMTP Accounts",
                                "icon" => "EnvelopeIcon",
                                "linkTo" => "/resources/smtp-accounts"
                            ],
                            [
                                "label" => "Payments",
                                "icon" => "CurrencyDollarIcon",
                                "linkTo" => "/resources/payments"
                            ],
                            [
                                "label" => "Diagnostics Logs",
                                "icon" => "ShieldCheckIcon",
                                "linkTo" => "/resources/diagnostics-logs"
                            ],
                            [
                                "label" => "Order Statuses",
                                "icon" => "ReceiptPercentIcon",
                                "linkTo" => "/resources/order-statuses"
                            ],
                        ]
                    ]
                ]
            ],
            [
                "title" => "Administration",
                "icon" => "UserIcon",
                "collapsable" => true,
                "items" => [
                    ["label" => "API Keys", "icon" => "LockClosedIcon", "linkTo" => "/resources/api-key-resources"],
                ]
            ]
        ];

        return $sidebarItems;
    }

    public function adminWithoutBrand ()
    {
        $sidebarItems = [
            [
                "title" => "Administration",
                "icon" => "UserIcon",
                "collapsable" => true,
                "items" => [
                    [
                        "label" => "Admin Settings", 
                        "icon" => "UserIcon", 
                        "linkTo" => "/admin-settings",
                        "external" => true
                    ],
                ]
            ]
        ];

        return $sidebarItems;
    }
}
