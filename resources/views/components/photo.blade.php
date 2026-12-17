{{-- Zdjęcie z panelu. Rozmiar w znaczniku sprawia, że strona nie skacze przy wczytywaniu. --}}
@props(['photo'])
<img src="{{ Storage::disk(\App\Models\Contracts\HasPhotos::PHOTO_DISK)->url($photo['path']) }}" alt="{{ $photo['alt'] }}" width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" {{ $attributes }}>
