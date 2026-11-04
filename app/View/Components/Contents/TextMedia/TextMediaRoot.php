<?php

declare(strict_types=1);

namespace App\View\Components\Contents\TextMedia;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Cms\Database\Seeders\Blocks\TextMediaBlockSeeder;
use Narsil\Cms\Enums\ContentElements\MediaPosition;

#endregion

final class TextMediaRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<string,mixed> $contentData
     * @param string|null $nodeId
     * @param string $paddingBottom
     * @param string $paddingTop
     *
     * @return void
     */
    public function __construct(
        array $contentData,
        ?string $nodeId = null,
        string $paddingBottom = '',
        string $paddingTop = '',
    ) {
        $this->contentData = $contentData;
        $this->mediaAsset = $this->getMediaAsset($contentData);
        $this->mediaPosition = $this->getMediaPosition($contentData);
        $this->nodeId = $nodeId;
        $this->paddingBottom = $paddingBottom;
        $this->paddingTop = $paddingTop;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var array<string,mixed>
     */
    public readonly array $contentData;

    /**
     * @var array<string,mixed>|null
     */
    public readonly ?array $mediaAsset;

    /**
     * @var MediaPosition
     */
    public readonly MediaPosition $mediaPosition;

    /**
     * @var string|null
     */
    public readonly ?string $nodeId;

    /**
     * @var string
     */
    public readonly string $paddingBottom;

    /**
     * @var string
     */
    public readonly string $paddingTop;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('components.contents.text-media.text-media-root');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array<string,mixed> $contentData
     *
     * @return array<string,mixed>|null
     */
    private function getMediaAsset(array $contentData): ?array
    {
        $asset = Arr::get($contentData, TextMediaBlockSeeder::MEDIA);
        $mediaAsset = null;

        if (is_array($asset))
        {
            $path = Arr::get($asset, Asset::PATH);

            if (is_string($path) && $path !== '')
            {
                $mediaAsset = $asset;
            }
        }

        return $mediaAsset;
    }

    /**
     * @param array<string,mixed> $contentData
     *
     * @return MediaPosition
     */
    private function getMediaPosition(array $contentData): MediaPosition
    {
        $mediaPosition = Arr::get($contentData, TextMediaBlockSeeder::MEDIA_POSITION, MediaPosition::BESIDE_TEXT_LEFT->value);

        return match ($mediaPosition)
        {
            'left' => MediaPosition::BESIDE_TEXT_LEFT,
            'right' => MediaPosition::BESIDE_TEXT_RIGHT,
            default => MediaPosition::tryFrom(is_string($mediaPosition) ? $mediaPosition : '') ?? MediaPosition::BESIDE_TEXT_LEFT,
        };
    }

    #endregion
}
