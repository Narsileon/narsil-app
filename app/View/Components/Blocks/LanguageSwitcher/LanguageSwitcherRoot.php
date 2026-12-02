<?php

declare(strict_types=1);

namespace App\View\Components\Blocks\LanguageSwitcher;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;
use Narsil\Cms\Models\Hosts\HostLocaleLanguage;
use Narsil\Cms\Models\Sites\SitePage;

#endregion

final class LanguageSwitcherRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<string,mixed> $page
     * @param array<string,string|null> $session
     *
     * @return void
     */
    public function __construct(
        array $page,
        array $session,
    ) {
        $this->page = $page;
        $this->session = $session;

        $this->displayLanguage = $this->getDisplayLanguage();
    }

    #endregion

    #region PROPERTIES

    /**
     * @var array<string,mixed>
     */
    public readonly array $page;

    /**
     * @var string
     */
    public readonly string $displayLanguage;

    /**
     * @var array<string,string|null>
     */
    public readonly array $session;

    #endregion

    #region PUBLIC METHODS

    /**
     * {@inheritDoc}
     */
    public function render(): View
    {
        return view('components.blocks.language-switcher.language-switcher-root');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @return string
     */
    private function getDisplayLanguage(): string
    {
        $urls = collect($this->page[SitePage::RELATION_URLS] ?? []);

        $locale = $this->session['locale'] ?? null;

        $currentUrl = $urls
            ->firstWhere(HostLocaleLanguage::LANGUAGE, $locale) ?? $urls->first();

        return (string) Arr::get(
            Arr::accessible($currentUrl) ? $currentUrl : (array) $currentUrl,
            HostLocaleLanguage::ATTRIBUTE_DISPLAY_LANGUAGE,
            $locale ?? '',
        );
    }

    #endregion
}
