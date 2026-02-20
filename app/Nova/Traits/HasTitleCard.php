<?php

namespace App\Nova\Traits;

use Laravel\Nova\Http\Requests\NovaRequest;
use Webdeva\CustomTitle\CustomTitle;
use Vendor\CustomButtons\CustomButtons;

trait HasTitleCard
{

    public static function getIndexTitle(): string
    {
        return static::label();
    }

    public static function getCreateTitle(): string
    {
        return "Create " . static::singularLabel();
    }

    public static function getEditTitle(): string
    {
        return "Edit " . static::singularLabel();
    }

    public static function getDetailTitle(): string
    {
        return static::singularLabel();
    }

    public static function getIndexSubtitle(): string
    {
        return "Create, Edit, Modify or Delete " . self::label();
    }

    public static function getCreateSubtitle(): string
    {
        return static::getIndexSubtitle();
    }

    public static function getEditSubtitle(): string
    {
        return static::getIndexSubtitle();
    }

    public static function getDetailSubtitle(): string
    {
        return static::getIndexSubtitle();
    }

    public static function showBackButton(): string
    {
        return true;
    }


    /**
     * Add custom cards logic to the resource.
     */
    public function cards(NovaRequest $request)
    {
        return [
            (new CustomTitle())->data([
                'title' => static::getIndexTitle(),
                'subtitle' => static::getIndexSubtitle(),
            ])->onlyOnIndex(),
            (new CustomTitle())->data([
                'title' => static::getEditTitle(),
                'subtitle' => static::getEditSubtitle(),
                'showBackButton' => static::showBackButton()
            ])->onlyOnForms()->showOnCreating(false),
            (new CustomTitle())->data([
                'title' => static::getCreateTitle(),
                'subtitle' => static::getCreateSubtitle(),
                'showBackButton' => static::showBackButton()
            ])->onlyOnForms()->showOnUpdating(false),
            (new CustomTitle())->data([
                'title' => static::getDetailTitle(),
                'subtitle' => static::getDetailSubtitle(),
                'showBackButton' => static::showBackButton()
            ])->onlyOnDetail(),
            (new CustomButtons())
        ];
    }
}
