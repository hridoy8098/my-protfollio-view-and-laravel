<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\Theme;
use App\Support\Normalize;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SettingsController extends Controller
{
    private const FONTS = ['raleway', 'roboto', 'poppins', 'inter', 'playfair', 'lora', 'space'];

    private const THEME_COLORS = [
        'accent', 'accent_dark', 'accent_soft', 'navy', 'navy_light',
        'heading', 'body', 'light', 'navm', 'danger', 'success',
    ];

    private const CONTACT_ERROR_KEYS = [
        'name_required', 'name_min', 'email_required', 'email_invalid',
        'subject_required', 'subject_min', 'message_required', 'message_min',
    ];

    public function edit(): Response
    {
        return Inertia::render('Admin/Settings', [
            'theme' => Theme::current()->toSiteArray(),
            'settings' => SiteSetting::current()->toSiteArray(),
            'fonts' => self::FONTS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'theme' => ['required', 'array'],
            'settings' => ['required', 'array'],
        ]);

        $theme = Theme::current();
        $themeInput = $request->input('theme', []);
        $themeDefaults = Theme::defaults();

        $themeData = [];
        foreach (self::THEME_COLORS as $field) {
            $value = is_string($themeInput[$field] ?? null) ? trim($themeInput[$field]) : '';
            $themeData[$field] = preg_match('/^#[0-9a-fA-F]{6}$/', $value) === 1
                ? strtolower($value)
                : ($theme->{$field} ?: $themeDefaults[$field]);
        }
        foreach (['font_heading', 'font_body', 'font_nav'] as $field) {
            $value = is_string($themeInput[$field] ?? null) ? strtolower(trim($themeInput[$field])) : '';
            $themeData[$field] = in_array($value, self::FONTS, true) ? $value : $theme->{$field};
        }
        $opacity = $themeInput['hero_overlay_opacity'] ?? $theme->hero_overlay_opacity;
        $themeData['hero_overlay_opacity'] = max(0, min(100, (int) $opacity));
        $theme->fill($themeData);
        $theme->save();

        $siteSetting = SiteSetting::current();
        $defaults = SiteSetting::defaults();
        $settingsInput = $request->input('settings', []);
        $settingsData = [];

        foreach ($defaults as $group => $groupDefaults) {
            $provided = is_array($settingsInput[$group] ?? null) ? $settingsInput[$group] : [];
            $settingsData[$group] = $this->sanitizeGroup($group, $groupDefaults, $provided);
        }

        $siteSetting->fill($settingsData);
        $siteSetting->save();

        return back()->with('success', 'Site settings and theme saved.');
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $provided
     * @return array<string, mixed>
     */
    private function sanitizeGroup(string $group, array $defaults, array $provided): array
    {
        $clean = [];

        foreach ($defaults as $key => $default) {
            $has = array_key_exists($key, $provided);
            $value = $has ? $provided[$key] : $default;

            if ($group === 'contact' && $key === 'fieldErrorRequired') {
                $errors = [];
                if (is_array($value)) {
                    foreach (self::CONTACT_ERROR_KEYS as $errorKey) {
                        $text = trim((string) ($value[$errorKey] ?? ''));
                        if ($text !== '') {
                            $errors[$errorKey] = $text;
                        }
                    }
                }
                $clean[$key] = $errors;
                continue;
            }

            if (is_bool($default)) {
                $clean[$key] = (bool) $value;
                continue;
            }

            if (is_array($default)) {
                $clean[$key] = Normalize::stringList($value);
                continue;
            }

            $clean[$key] = is_scalar($value) ? trim((string) $value) : (string) $default;
        }

        return $clean;
    }
}
