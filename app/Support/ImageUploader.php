<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploader
{
    public const MIMES = 'jpeg,jpg,png,webp';

    public const MAX_KB = 2048;

    public static function rules(bool $required = true): array
    {
        return array_values(array_filter([
            $required ? 'required' : 'nullable',
            'file',
            'mimes:'.self::MIMES,
            'max:'.self::MAX_KB,
        ]));
    }

    public static function messages(string $field = 'image'): array
    {
        $label = match ($field) {
            'logo' => 'logo',
            'avatar' => 'photo',
            default => 'image',
        };

        return [
            "{$field}.required" => "Please upload a {$label}. Only JPEG, JPG, PNG, or WEBP files are allowed.",
            "{$field}.file" => "Please upload a valid {$label} file.",
            "{$field}.mimes" => 'Only JPEG, JPG, PNG, or WEBP files are allowed.',
            "{$field}.max" => 'The '.$label.' must not be larger than 2MB.',
        ];
    }

    public static function store(?UploadedFile $file, string $directory, ?string $oldPath = null): ?string
    {
        if (! $file) {
            return $oldPath;
        }

        if ($oldPath) {
            self::delete($oldPath);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg');
        $filename = Str::uuid()->toString().'.'.$extension;
        $relativeDirectory = 'uploads/'.$directory;
        $absoluteDirectory = public_path($relativeDirectory);

        if (! is_dir($absoluteDirectory)) {
            mkdir($absoluteDirectory, 0755, true);
        }

        $file->move($absoluteDirectory, $filename);

        return $relativeDirectory.'/'.$filename;
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $publicFile = public_path(ltrim($path, '/'));
        if (is_file($publicFile)) {
            unlink($publicFile);
        }

        $legacyPublic = public_path('uploads/'.ltrim($path, '/'));
        if (is_file($legacyPublic)) {
            unlink($legacyPublic);
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $path = str_replace('\\', '/', ltrim($path, '/'));
        $relative = self::resolvePublicPath($path);

        if (! $relative) {
            return null;
        }

        return self::publicUrl($relative);
    }

    protected static function resolvePublicPath(string $path): ?string
    {
        $candidates = [$path];

        if (! str_starts_with($path, 'uploads/')) {
            $candidates[] = 'uploads/'.$path;
        }

        if (! str_starts_with($path, 'storage/')) {
            $candidates[] = 'storage/'.$path;
        }

        foreach ($candidates as $candidate) {
            if (is_file(public_path($candidate))) {
                return $candidate;
            }
        }

        $legacyStorage = storage_path('app/public/'.$path);
        if (is_file($legacyStorage)) {
            $destination = public_path('uploads/'.$path);
            $directory = dirname($destination);

            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            copy($legacyStorage, $destination);

            return 'uploads/'.$path;
        }

        if (str_starts_with($path, 'uploads/')) {
            return $path;
        }

        return null;
    }

    protected static function publicUrl(string $relativePath): string
    {
        $relativePath = ltrim($relativePath, '/');

        if (app()->runningInConsole()) {
            return asset($relativePath);
        }

        $base = rtrim(request()->getSchemeAndHttpHost().request()->getBasePath(), '/');

        return $base.'/'.$relativePath;
    }
}
