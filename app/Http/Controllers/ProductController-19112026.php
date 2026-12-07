<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    private static array $products = [
        'potato-flakes'       => ['name' => 'Potato Flakes',            'category' => 'Dehydrated Potato'],
        'potato-granules'     => ['name' => 'Potato Granules',          'category' => 'Dehydrated Potato'],
        'potato-flour'        => ['name' => 'Potato Flour',             'category' => 'Dehydrated Potato'],
        'potato-shred'           => ['name' => 'Potato Shreds/Slices/Cubes',  'category' => 'Dehydrated Potato'],
        'instant-mashed-potato'  => ['name' => 'Instant Mashed Potatoes',     'category' => 'Dehydrated Potato'],
        'frozen-cube-slices'     => ['name' => 'Frozen Slices / Cubes / Dices', 'category' => 'Frozen Potato'],
        'french-fries'           => ['name' => 'French Fries',                 'category' => 'Frozen Potato'],
        'carrot'              => ['name' => 'Dehydrated Carrot',        'category' => 'Dehydrated Vegetables'],
        'daucus-carota'       => ['name' => 'Dehydrated Vegetables',    'category' => 'Dehydrated Vegetables'],
        'potato-stix'         => ['name' => 'Potato Stix',              'category' => 'Frozen Potato'],
        'frozen-specialities' => ['name' => 'Frozen Specialities',      'category' => 'Frozen Potato'],
        'frozen-vegetables'   => ['name' => 'Frozen Vegetables',        'category' => 'Frozen Vegetables'],
    ];

    public function show(string $slug)
    {
        $product = self::$products[$slug] ?? ['name' => ucwords(str_replace('-', ' ', $slug)), 'category' => 'Products'];

        $viewName = "products.{$slug}";
        if (!view()->exists($viewName)) {
            $viewName = 'products.show';
        }

        return view($viewName, ['innerPageHeader' => true, 'product' => $product, 'slug' => $slug]);
    }
}
