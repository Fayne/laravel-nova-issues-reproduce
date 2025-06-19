<?php

namespace App\Nova\Repeaters;

use Laravel\Nova\Fields\Repeater;
use Laravel\Nova\Fields\Repeater\Repeatable;
use Laravel\Nova\Http\Requests\NovaRequest;

class LevelOne extends Repeatable
{
    /**
     * Get the fields displayed by the repeatable.
     *
     * @return array<int, \Laravel\Nova\Fields\Field>
     */
    public function fields(NovaRequest $request): array
    {
        return [
            Repeater::make('Level Two')
                ->repeatables([
                    LevelTwo::make(),
                ])->asJson(),
        ];
    }
}
