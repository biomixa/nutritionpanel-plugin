<?php

namespace Biomixa\NutritionPanel\Components;

use Biomixa\NutritionPanel\Classes\Nutrition;
use Cms\Classes\ComponentBase;

/**
 * Nutrition facts table. The numbers come from the component inspector, or from
 * a "values" array passed in the component tag.
 */
class NutritionPanel extends ComponentBase
{
    /** @var Nutrition|null What the partial shows. */
    public $nutrition;

    public function componentDetails()
    {
        return [
            'name'        => 'Nutrition Panel',
            'description' => 'Nutrition facts table for a recipe, with percent Daily Values.',
        ];
    }

    public function defineProperties()
    {
        $properties = [
            'caption' => [
                'title'   => 'Table caption',
                'type'    => 'string',
                'default' => 'Nutrition per serving',
            ],
            'serving' => [
                'title'       => 'Serving size',
                'description' => 'For example: 1 bowl (250 g)',
                'type'        => 'string',
            ],
            'servings' => [
                'title'       => 'Servings in the recipe',
                'description' => 'Needed only when the numbers are for the whole recipe.',
                'type'        => 'string',
            ],
            'recipeTotals' => [
                'title'       => 'Numbers are for the whole recipe',
                'description' => 'The plugin divides them by the number of servings.',
                'type'        => 'checkbox',
                'default'     => false,
            ],
            'loadCss' => [
                'title'   => 'Load the plugin stylesheet',
                'type'    => 'checkbox',
                'default' => true,
            ],
            'calories' => ['title' => 'Calories', 'type' => 'string', 'group' => 'Nutrients'],
        ];

        foreach (Nutrition::NUTRIENTS as $key => [$label, $unit]) {
            $properties[$key] = [
                'title' => $label . ' (' . $unit . ')',
                'type'  => 'string',
                'group' => 'Nutrients',
            ];
        }

        return $properties;
    }

    public function onRun()
    {
        if ($this->property('loadCss')) {
            $this->addCss('/plugins/biomixa/nutritionpanel/assets/css/nutrition-panel.css');
        }
    }

    public function onRender()
    {
        $values = $this->property('values');
        if (!is_array($values)) {
            $values = $this->getProperties();
        }

        $this->nutrition = Nutrition::make($values, (bool) $this->property('recipeTotals'));
    }
}
