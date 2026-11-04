<?php

declare(strict_types=1);

namespace App\View\Components\Contents\Media;

#region USE

use Illuminate\Contracts\View\View;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\ComponentAttributeBag;
use Narsil\Base\Enums\FileExtensionEnum;
use Narsil\Base\Enums\FileMimeEnum;
use Narsil\Base\Models\Storages\Asset;
use Narsil\Base\Services\Assets\AssetImageService;

#endregion

final class MediaFigure extends Component
{
    #region CONSTRUCTOR

    /**
     * @param array<string,mixed> $asset
     * @param string $sizes
     *
     * @return void
     */
    public function __construct(array $asset, string $sizes = '100vw')
    {
        $this->media = $this->getMedia($asset);

        $imageAttributes = new ComponentAttributeBag();

        if ($this->media && $this->media['type'] === 'image')
        {
            $imageAttributes = app(AssetImageService::class)->attributes($asset, $sizes);
        }

        $this->imageAttributes = $imageAttributes;
    }

    #endregion

    #region PROPERTIES

    /**
     * @var ComponentAttributeBag
     */
    public readonly ComponentAttributeBag $imageAttributes;

    /**
     * @var array<string,mixed>|null
     */
    public readonly ?array $media;

    #endregion

    #region PUBLIC METHODS

    /**
     * @return View
     */
    public function render(): View
    {
        return view('components.contents.media.media-figure');
    }

    /**
     * @return bool
     */
    public function shouldRender(): bool
    {
        return $this->media !== null;
    }

    #endregion

    #region PRIVATE METHODS

    /**
     * @param array<string,mixed> $asset
     *
     * @return array<string,mixed>|null
     */
    private function getMedia(array $asset): ?array
    {
        $path = Arr::get($asset, Asset::PATH);
        $media = null;

        if (is_string($path) && $path !== '')
        {
            $extension = Str::lower((string) Arr::get($asset, Asset::ATTRIBUTE_EXTENSION, pathinfo($path, PATHINFO_EXTENSION)));
            $mimeType = $this->getMediaMimeType($extension);
            $type = 'image';

            if ($mimeType)
            {
                $type = 'video';
            }

            $media = [
                'caption' => (string) Arr::get($asset, Asset::CAPTION, ''),
                'mime_type' => $mimeType,
                'type' => $type,
                'url' => Storage::disk('public')->url($path),
            ];
        }

        return $media;
    }

    /**
     * @param string $extension
     *
     * @return string|null
     */
    private function getMediaMimeType(string $extension): ?string
    {
        return match ($extension)
        {
            FileExtensionEnum::M4V->value => FileMimeEnum::VIDEO_MP4->value,
            FileExtensionEnum::MOV->value => FileMimeEnum::VIDEO_QUICKTIME->value,
            FileExtensionEnum::MP4->value => FileMimeEnum::VIDEO_MP4->value,
            FileExtensionEnum::OGG->value => FileMimeEnum::VIDEO_OGG->value,
            FileExtensionEnum::OGV->value => FileMimeEnum::VIDEO_OGG->value,
            FileExtensionEnum::WEBM->value => FileMimeEnum::VIDEO_WEBM->value,
            default => null,
        };
    }

    #endregion
}
