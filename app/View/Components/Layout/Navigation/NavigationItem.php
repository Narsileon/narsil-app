<?php

declare(strict_types=1);

namespace App\View\Components\Layout\Navigation;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Illuminate\View\Component;

#endregion

final class NavigationItem extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<string,mixed> $item
     * @param bool $nested
     *
     * @return void
     */
    public function __construct(array $item, bool $nested = false)
    {
        $url = $item['url'] ?? null;

        $this->active = is_string($url) && ($url === '' || Str::startsWith(request()->url(), $url));
        $this->children = is_array($item['children'] ?? null) ? $item['children'] : [];
        $this->nested = $nested;
        $this->title = is_string($item['title'] ?? null) ? $item['title'] : '';
        $this->url = is_string($url) ? $url : '#';
    }

    #endregion

    #region PROPERTIES

    /**
     * @var bool
     */
    public readonly bool $active;

    /**
     * @var array<int,array<string,mixed>>
     */
    public readonly array $children;

    /**
     * @var bool
     */
    public readonly bool $nested;

    /**
     * @var string
     */
    public readonly string $title;

    /**
     * @var string
     */
    public readonly string $url;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('components.layout.navigation.navigation-item');
    }

    #endregion
}
