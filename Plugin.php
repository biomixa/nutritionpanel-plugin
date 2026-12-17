<?php

namespace Biomixa\NutritionPanel;

use Biomixa\NutritionPanel\Classes\Nutrition;
use System\Classes\PluginBase;

/**
 * Nutrition Panel: nutrition facts for recipe pages.
 *
 * @copyright (c) 2026 BIOMIXA https://biomixa.com
 * @license   MIT
 */
class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name'        => 'Nutrition Panel',
            'description' => 'Nutrition facts table for recipe pages, with percent Daily Values and schema.org data.',
            'author'      => 'BIOMIXA',
            'icon'        => 'icon-cutlery',
            'homepage'    => 'https://biomixa.com/',
        ];
    }

    public function registerComponents()
    {
        return [
            \Biomixa\NutritionPanel\Components\NutritionPanel::class => 'nutritionPanel',
        ];
    }

    public function registerMarkupTags()
    {
        return [
            'functions' => [
                // Array for the "nutrition" property of your own Recipe data, or null.
                'nutrition_schema' => function ($values, $recipeTotals = false) {
                    $nutrition = Nutrition::make($values, (bool) $recipeTotals);

                    return $nutrition === null ? null : $nutrition->toSchema();
                },
            ],
        ];
    }
}
