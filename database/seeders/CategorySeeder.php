<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $brands = Brand::all();

        if ($brands->isNotEmpty()) {
            $categories = [
                'ExampleBrand Business' => [
                    'Black Ops 3' => [
                        'BO3 Account Boost' => [
                            'BO3 Account Boost PS4/PS5' => 0,
                            'BO3 Account Boost Steam' => 0
                        ],
                        'BO3 Modded Packages' => [
                            'BO3 Modded Packages PS4/PS5' => 0,
                            'BO3 Modded Packages Steam' => 0
                        ]
                    ],
                    'FC 24' => [
                        'FC 24 Coins (Console)' => 0
                    ],
                    'Forza Horizon' => [
                        'Forza Credit Boost' => [
                            'Forza Credit Boost Steam' => 0,
                            'Forza Credit Boost Windows' => 0,
                            'Forza Credit Boost Xbox' => 0
                        ],
                        'Forza Modded Accounts' => [
                            'Forza Modded Accounts Xbox/Windows' => 0,
                            'Forza Modded Accounts Steam' => 0
                        ]
                    ],
                    'Minecraft' => [
                        'Minecraft Skins' => [
                            'Minecraft Skins PC' => 0,
                            'Minecraft Skins Console' => 0
                        ],
                        'Minecraft Mods' => [
                            'Minecraft Mods PC' => 0,
                            'Minecraft Mods Console' => 0
                        ]
                    ],
                    'Fortnite' => [
                        'Fortnite V-Bucks' => [
                            'Fortnite V-Bucks PS4/PS5' => 0,
                            'Fortnite V-Bucks Xbox' => 0,
                            'Fortnite V-Bucks PC' => 0
                        ],
                        'Fortnite Skins' => [
                            'Fortnite Skins PS4/PS5' => 0,
                            'Fortnite Skins Xbox' => 0,
                            'Fortnite Skins PC' => 0
                        ]
                    ],
                    'Call of Duty: Warzone' => [
                        'Warzone Modded Accounts' => [
                            'Warzone Modded Accounts PS4/PS5' => 0,
                            'Warzone Modded Accounts Xbox' => 0,
                            'Warzone Modded Accounts PC' => 0
                        ]
                    ],
                    'Apex Legends' => [
                        'Apex Legends Modded Accounts' => [
                            'Apex Legends Modded Accounts PS4/PS5' => 0,
                            'Apex Legends Modded Accounts Xbox' => 0,
                            'Apex Legends Modded Accounts PC' => 0
                        ]
                    ],
                    'Valorant' => [
                        'Valorant Modded Accounts' => [
                            'Valorant Modded Accounts PC' => 0
                        ]
                    ],
                    'League of Legends' => [
                        'LoL Modded Accounts' => [
                            'LoL Modded Accounts PC' => 0
                        ]
                    ],
                    'PUBG' => [
                        'PUBG Modded Accounts' => [
                            'PUBG Modded Accounts PS4/PS5' => 0,
                            'PUBG Modded Accounts Xbox' => 0,
                            'PUBG Modded Accounts PC' => 0
                        ]
                    ],
                    'Overwatch' => [
                        'Overwatch Modded Accounts' => [
                            'Overwatch Modded Accounts PS4/PS5' => 0,
                            'Overwatch Modded Accounts Xbox' => 0,
                            'Overwatch Modded Accounts PC' => 0
                        ]
                    ],
                    'Rainbow Six Siege' => [
                        'R6S Modded Accounts' => [
                            'R6S Modded Accounts PS4/PS5' => 0,
                            'R6S Modded Accounts Xbox' => 0,
                            'R6S Modded Accounts PC' => 0
                        ]
                    ],
                    'Rocket League' => [
                        'Rocket League Modded Accounts' => [
                            'Rocket League Modded Accounts PS4/PS5' => 0,
                            'Rocket League Modded Accounts Xbox' => 0,
                            'Rocket League Modded Accounts PC' => 0
                        ]
                    ],
                    'FIFA 23' => [
                        'FIFA 23 Modded Accounts' => [
                            'FIFA 23 Modded Accounts PS4/PS5' => 0,
                            'FIFA 23 Modded Accounts Xbox' => 0,
                            'FIFA 23 Modded Accounts PC' => 0
                        ]
                    ],
                    'NBA 2K23' => [
                        'NBA 2K23 Modded Accounts' => [
                            'NBA 2K23 Modded Accounts PS4/PS5' => 0,
                            'NBA 2K23 Modded Accounts Xbox' => 0,
                            'NBA 2K23 Modded Accounts PC' => 0
                        ]
                    ],
                    'Madden NFL 23' => [
                        'Madden NFL 23 Modded Accounts' => [
                            'Madden NFL 23 Modded Accounts PS4/PS5' => 0,
                            'Madden NFL 23 Modded Accounts Xbox' => 0,
                            'Madden NFL 23 Modded Accounts PC' => 0
                        ]
                    ],
                    'The Division 2' => [
                        'The Division 2 Modded Accounts' => [
                            'The Division 2 Modded Accounts PS4/PS5' => 0,
                            'The Division 2 Modded Accounts Xbox' => 0,
                            'The Division 2 Modded Accounts PC' => 0
                        ]
                    ],
                    'Destiny 2' => [
                        'Destiny 2 Modded Accounts' => [
                            'Destiny 2 Modded Accounts PS4/PS5' => 0,
                            'Destiny 2 Modded Accounts Xbox' => 0,
                            'Destiny 2 Modded Accounts PC' => 0
                        ]
                    ],
                    'Elder Scrolls Online' => [
                        'ESO Modded Accounts' => [
                            'ESO Modded Accounts PS4/PS5' => 0,
                            'ESO Modded Accounts Xbox' => 0,
                            'ESO Modded Accounts PC' => 0
                        ]
                    ],
                    'World of Warcraft' => [
                        'WoW Modded Accounts' => [
                            'WoW Modded Accounts PC' => 0
                        ]
                    ],
                    'Diablo III' => [
                        'Diablo III Modded Accounts' => [
                            'Diablo III Modded Accounts PS4/PS5' => 0,
                            'Diablo III Modded Accounts Xbox' => 0,
                            'Diablo III Modded Accounts PC' => 0
                        ]
                    ],
                    'Star Wars Battlefront II' => [
                        'SWBF2 Modded Accounts' => [
                            'SWBF2 Modded Accounts PS4/PS5' => 0,
                            'SWBF2 Modded Accounts Xbox' => 0,
                            'SWBF2 Modded Accounts PC' => 0
                        ]
                    ],
                    'Battlefield V' => [
                        'BFV Modded Accounts' => [
                            'BFV Modded Accounts PS4/PS5' => 0,
                            'BFV Modded Accounts Xbox' => 0,
                            'BFV Modded Accounts PC' => 0
                        ]
                    ],
                    'Cyberpunk 2077' => [
                        'Cyberpunk 2077 Modded Accounts' => [
                            'Cyberpunk 2077 Modded Accounts PS4/PS5' => 0,
                            'Cyberpunk 2077 Modded Accounts Xbox' => 0,
                            'Cyberpunk 2077 Modded Accounts PC' => 0
                        ]
                    ],
                    'Red Dead Redemption 2' => [
                        'RDR2 Modded Accounts' => [
                            'RDR2 Modded Accounts PS4/PS5' => 0,
                            'RDR2 Modded Accounts Xbox' => 0,
                            'RDR2 Modded Accounts PC' => 0
                        ]
                    ],
                    'Assassin\'s Creed Valhalla' => [
                        'AC Valhalla Modded Accounts' => [
                            'AC Valhalla Modded Accounts PS4/PS5' => 0,
                            'AC Valhalla Modded Accounts Xbox' => 0,
                            'AC Valhalla Modded Accounts PC' => 0
                        ]
                    ],
                    'Fallout 76' => [
                        'Fallout 76 Modded Accounts' => [
                            'Fallout 76 Modded Accounts PS4/PS5' => 0,
                            'Fallout 76 Modded Accounts Xbox' => 0,
                            'Fallout 76 Modded Accounts PC' => 0
                        ]
                    ],
                    'Elden Ring' => [
                        'Elden Ring Modded Accounts' => [
                            'Elden Ring Modded Accounts PS4/PS5' => 0,
                            'Elden Ring Modded Accounts Xbox' => 0,
                            'Elden Ring Modded Accounts PC' => 0
                        ]
                    ],
                    'Hogwarts Legacy' => [
                        'Hogwarts Legacy Modded Accounts' => [
                            'Hogwarts Legacy Modded Accounts PS4/PS5' => 0,
                            'Hogwarts Legacy Modded Accounts Xbox' => 0,
                            'Hogwarts Legacy Modded Accounts PC' => 0
                        ]
                    ],
                    'Game Development' => [
                        'Game Assets' => [
                            '2D Assets' => 0,
                            '3D Assets' => 0
                        ],
                        'Game Tutorials' => [
                            'Beginner Tutorials' => 0,
                            'Advanced Tutorials' => 0
                        ]
                    ],
                    'Software Development' => [
                        'Software Tools' => [
                            'Code Editors' => 0,
                            'Debugging Tools' => 0
                        ],
                        'Software Libraries' => [
                            'JavaScript Libraries' => 0,
                            'PHP Libraries' => 0
                        ]
                    ]
                ],
                'ExampleBrand Business' => [
                    'GTA V' => [
                        'GTA V Modded Accounts' => [
                            'GTA V Modded Accounts PS4/PS5' => 0,
                            'GTA V Modded Accounts Xbox' => 0,
                            'GTA V Modded Accounts PC' => 0
                        ]
                    ],
                ]
            ];

            foreach ($brands as $brand) {
                if (isset($categories[$brand->business_name])) {
                    $this->createCategories($categories[$brand->business_name], $brand->id);
                }
            }
        } else {
            $this->command->info('No brands found in the database. Please seed brands first.');
        }
    }

    private function createCategories(array $categories, int $brandId, int $parentId = null, string $parentFullName = '')
    {
        foreach ($categories as $categoryName => $subcategories) {
            $slug = Str::slug($categoryName);
            $existingCategory = Category::where('slug', $slug)->where('brand_id', $brandId)->first();

            if ($existingCategory) {
                $category = $existingCategory;
            } else {
                $fullName = $parentFullName ? $parentFullName . ' > ' . $categoryName : $categoryName;
                $category = Category::create([
                    'name' => $categoryName,
                    'full_name' => $fullName,
                    'slug' => $slug,
                    'brand_id' => $brandId,
                    'parent_id' => $parentId,
                    'status' => 'enabled',
                    'description' => $this->generateCreativeDescription($categoryName),
                    'display_order' => 0,
                    'commission_amount' => mt_rand(0, 9000) / 100,
                    'commission_type' => array_rand(Category::$commissionTypes)
                ]);
            }

            if (is_array($subcategories) && !empty($subcategories)) {
                $this->createCategories($subcategories, $brandId, $category->id, $category->full_name);
            }
        }
    }

    private function generateCreativeDescription(string $categoryName): string
    {
        $descriptions = [
            "Dive into the world of {$categoryName} and discover endless possibilities!",
            "Unlock the secrets of {$categoryName} and elevate your experience.",
            "Explore the fascinating realm of {$categoryName} and unleash your potential.",
            "Step into the adventure of {$categoryName} and embark on a journey like no other.",
            "Experience the magic of {$categoryName} and transform your world.",
            "Discover the hidden gems of {$categoryName} and enhance your skills.",
            "Immerse yourself in the wonders of {$categoryName} and achieve greatness.",
            "Unleash your creativity with {$categoryName} and make your mark.",
            "Embrace the challenge of {$categoryName} and conquer new heights.",
            "Unlock the full potential of {$categoryName} and become a master."
        ];

        return $descriptions[array_rand($descriptions)];
    }
}
