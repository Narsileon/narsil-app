<?php

declare(strict_types=1);

namespace App\View\Components\Contents;

#region USE

use Illuminate\View\Component;
use Narsil\Base\Narsil;

#endregion

final class ContentRenderer extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<string,mixed> $content
     *
     * @return void
     */
    public function __construct(array $content)
    {
        $handle = $content['handle'] ?? null;
        $this->registeredComponent = app(Narsil::class)->contentComponents()[$handle] ?? null;

        $this->contentView = match ($handle)
        {
            'accordion' => 'components.contents.accordion.accordion-root',
            'button' => 'components.contents.button.button-root',
            'call_to_action' => 'components.contents.call-to-action.call-to-action-root',
            'form' => 'components.contents.form.form-root',
            'headline' => 'components.contents.headline.headline-root',
            'hero_header' => 'components.contents.hero-header.hero-header-root',
            'media' => 'components.contents.media.media-root',
            'navigation' => 'components.contents.navigation.navigation-root',
            'text_media' => 'components.contents.text-media.text-media-root',
            'text' => 'components.contents.text.text-root',
            default => null,
        };

        $this->contentData = $this->getContentData($content['children'] ?? [], $handle);
        $this->nodeId = $content['uuid'] ?? null;
        $this->pages = array_column($this->contentData['pages'] ?? [], 'page');

        $padding = $this->contentData['layout']['padding'] ?? [];

        $this->paddingBottom = is_string($padding['bottom'] ?? null) && $padding['bottom'] !== '' ? $padding['bottom'] : 'sm';
        $this->paddingTop = is_string($padding['top'] ?? null) && $padding['top'] !== '' ? $padding['top'] : 'sm';
    }

    #endregion

    #region PROPERTIES

    /**
     * @var array<string,mixed>
     */
    public readonly array $contentData;

    /**
     * @var string|null
     */
    public readonly ?string $contentView;

    /**
     * @var string|null
     */
    public readonly ?string $nodeId;

    /**
     * @var string|null
     */
    public readonly ?string $registeredComponent;

    /**
     * @var string
     */
    public readonly string $paddingBottom;

    /**
     * @var string
     */
    public readonly string $paddingTop;

    /**
     * @var array<int,array<string,mixed>>
     */
    public readonly array $pages;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return string
     */
    public function render(): string
    {
        return 'components.contents.content-renderer';
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array<string,mixed> $contentData
     * @param string|null $handle
     *
     * @return array<string,mixed>
     */
    private function getContentData(array $contentData, ?string $handle): array
    {
        if ($handle === 'headline')
        {
            if (!is_string($contentData['level'] ?? null) || $contentData['level'] === '')
            {
                $contentData['level'] = 'h2';
            }

            if (!is_string($contentData['style'] ?? null) || $contentData['style'] === '')
            {
                $contentData['style'] = 'h2';
            }
        }
        elseif (in_array($handle, ['text', 'text_media'], true))
        {
            $heading = $contentData['heading'] ?? [];

            if (!is_array($heading))
            {
                $heading = [];
            }

            if (!is_string($heading['level'] ?? null) || $heading['level'] === '')
            {
                $heading['level'] = 'h2';
            }

            if (!is_string($heading['style'] ?? null) || $heading['style'] === '')
            {
                $heading['style'] = 'h2';
            }

            $contentData['heading'] = $heading;
        }

        return $contentData;
    }

    #endregion
}
