<?php

declare(strict_types=1);

namespace App\View\Components\Blocks\Headline;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

#endregion

final class HeadlineRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param string $level
     * @param string|null $subtitle
     * @param string $variant
     *
     * @return void
     */
    public function __construct(
        string $level = 'h2',
        ?string $subtitle = null,
        string $variant = 'h2',
    ) {
        $this->level = $level;
        $this->subtitle = $subtitle;
        $this->variant = $variant;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var string
     */
    public readonly string $level;

    /**
     * @var string|null
     */
    public readonly ?string $subtitle;

    /**
     * @var string
     */
    public readonly string $variant;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('components.blocks.headline.headline-root');
    }

    #endregion
}
