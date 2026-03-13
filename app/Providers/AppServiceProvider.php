<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    // public function boot()
    // {
    //     view()->share(
    //         'header_categories',
    //         Category::with([
    //             'subcategories' => function ($q) {
    //                 $q->active()->with([
    //                     'innercategories' => function ($q2) {
    //                         $q2->active();
    //                     }
    //                 ]);
    //             }
    //         ])->active()->get()
    //     );
    // }

     public function boot()
    {
        if (Schema::hasTable('categories')) {

            view()->share(
                'header_categories',
                Category::with([
                    'subcategories' => function ($q) {
                        $q->active()->with([
                            'innercategories' => function ($q2) {
                                $q2->active();
                            }
                        ]);
                    }
                ])->active()->get()
            );

        }
    }
}
