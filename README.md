# Nutrition Panel for October CMS

Put a nutrition facts table on your recipe pages. You type the amounts, the plugin works out the percent Daily Values and prints a plain HTML table that screen readers can follow.

## Installation

```
php artisan plugin:install Biomixa.NutritionPanel --from=https://github.com/biomixa/nutritionpanel-plugin.git
```

Or copy this repository to `plugins/biomixa/nutritionpanel` and run `php artisan october:migrate`.

Needs October CMS 3 or 4 and PHP 8.1 or later. Tested on October CMS 4.4.15 with PHP 8.4.

## Use the component

Add **Nutrition Panel** to a page in the CMS editor and fill in the numbers in the inspector, or write them in the page file:

```
[nutritionPanel]
serving = "1 bowl (250 g)"
servings = 4
recipeTotals = 1
calories = "840"
fat = "31.2"
sodium = "2300"
protein = "48"
==
{% component 'nutritionPanel' %}
```

With `recipeTotals` on, the numbers are for the whole recipe and the plugin divides them by `servings`. If the number of servings is missing, nothing is printed, because the result would be wrong.

## Use it with your own data

Recipes stored in Tailor or in your own model can be passed as an array:

```twig
{% component 'nutritionPanel' values={
    serving: recipe.serving,
    calories: recipe.calories,
    fat: recipe.fat,
    sodium: recipe.sodium
} %}
```

## Data for search engines

`nutrition_schema()` returns a schema.org `NutritionInformation` array for your Recipe markup:

```twig
<script type="application/ld+json">
{{ {
    '@context': 'https://schema.org',
    '@type': 'Recipe',
    name: recipe.name,
    nutrition: nutrition_schema({serving: '1 bowl', calories: 210, fat: 7.8})
}|json_encode|raw }}
</script>
```

The second argument, `true`, means the numbers are recipe totals.

## Fields

| Field | Unit |
| --- | --- |
| `fat`, `saturatedfat`, `transfat`, `carbohydrate`, `fiber`, `sugars`, `addedsugars`, `protein` | g |
| `cholesterol`, `sodium`, `calcium`, `iron`, `potassium` | mg |
| `vitamind` | mcg |

Empty fields are left out. `1.5` and `1,5` both work.

## Limits

- Percentages use the US Daily Values for adults and children 4 and older (21 CFR 101.9). Protein has no percentage, because the rule needs a protein quality correction.
- The table is for recipes and articles. It is not a packaged food label: it does not follow the FDA layout or rounding steps.
- Table labels are in English. To change them, override the partial: copy `components/nutritionpanel/default.htm` to `partials/nutritionPanel/default.htm` in your theme.

MIT license. Made by [BIOMIXA](https://biomixa.com/) with AI assistance.
