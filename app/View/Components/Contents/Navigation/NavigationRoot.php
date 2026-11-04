<?php

declare(strict_types=1);

namespace App\View\Components\Contents\Navigation;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

#endregion

final class NavigationRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<int,array<string,mixed>> $pages
     * @param string|null $nodeId
     * @param string $paddingBottom
     * @param string $paddingTop
     *
     * @return void
     */
    public function __construct(
        array $pages,
        ?string $nodeId = null,
        string $paddingBottom = 'sm',
        string $paddingTop = 'sm',
    ) {
        $this->containerPadding = $this->getContainerPadding($paddingBottom, $paddingTop);
        $this->nodeId = $nodeId;
        $this->pages = $pages;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var string
     */
    public readonly string $containerPadding;

    /**
     * @var string|null
     */
    public readonly ?string $nodeId;

    /**
     * @var array<int,array<string,mixed>>
     */
    public readonly array $pages;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('components.contents.navigation.navigation-root');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param string $paddingBottom
     * @param string $paddingTop
     *
     * @return string
     */
    private function getContainerPadding(string $paddingBottom, string $paddingTop): string
    {
        if ($paddingTop === 'lg' || $paddingBottom === 'lg')
        {
            return 'pt-16 pb-16 md:pt-24 md:pb-24 lg:pt-32 lg:pb-32 xl:pt-40 xl:pb-40';
        }

        if ($paddingTop === 'md' || $paddingBottom === 'md')
        {
            return 'pt-8 pb-8 md:pt-12 md:pb-12 lg:pt-16 lg:pb-16 xl:pt-20 xl:pb-20';
        }

        if ($paddingTop === 'sm' || $paddingBottom === 'sm')
        {
            return 'pt-4 pb-4 md:pt-6 md:pb-6 lg:pt-8 lg:pb-8 xl:pt-10 xl:pb-10';
        }

        return '';
    }

    #endregion
}
