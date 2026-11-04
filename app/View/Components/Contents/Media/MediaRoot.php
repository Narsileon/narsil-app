<?php

declare(strict_types=1);

namespace App\View\Components\Contents\Media;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\View\Component;
use Narsil\Cms\Database\Seeders\Blocks\MediaBlockSeeder;

#endregion

final class MediaRoot extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<string,mixed> $contentData
     * @param string|null $nodeId
     *
     * @return void
     */
    public function __construct(array $contentData, ?string $nodeId = null)
    {
        $this->asset = $this->getAsset($contentData);
        $this->nodeId = $nodeId;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var array<string,mixed>
     */
    public readonly array $asset;

    /**
     * @var string|null
     */
    public readonly ?string $nodeId;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('components.contents.media.media-root');
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array<string,mixed> $contentData
     *
     * @return array<string,mixed>
     */
    private function getAsset(array $contentData): array
    {
        $asset = Arr::get($contentData, MediaBlockSeeder::MEDIA);
        $resolvedAsset = [];

        if (is_array($asset))
        {
            $resolvedAsset = $asset;
        }

        return $resolvedAsset;
    }

    #endregion
}
