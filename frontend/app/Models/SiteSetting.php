<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'meta',
        'hero',
        'footer',
        'section_subtitles',
        'resume_labels',
        'service_details',
        'contact',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'hero' => 'array',
            'footer' => 'array',
            'section_subtitles' => 'array',
            'resume_labels' => 'array',
            'service_details' => 'array',
            'contact' => 'array',
        ];
    }

    public static function defaults(): array
    {
        return [
            'meta' => [
                'site_title' => 'Hridoy Hussain - Full-Stack Developer & AI/ML Engineer',
                'description' => '',
                'keywords' => [],
                'og_title' => '',
                'og_description' => '',
                'og_image' => '',
                'canonical_url' => '',
                'lang' => 'en',
                'favicon_url' => '/icon.png',
                'apple_icon_url' => '',
            ],
            'hero' => [
                'hello_prefix' => "Hello, I'm",
                'typed_prefix' => "I'm a",
                'primary_label' => 'View My Work',
                'primary_link' => '/#portfolio',
                'cv_label' => 'Download CV',
                'cv_soon_label' => '(soon)',
                'contact_label' => 'Contact Me',
                'contact_link' => '/#contact',
            ],
            'footer' => [
                'copyright_text' => 'All Rights Reserved',
                'show_credit' => false,
                'credit_html' => '',
            ],
            'section_subtitles' => [
                'about' => '',
                'skills' => '',
                'resume' => '',
                'portfolio' => '',
                'blog' => '',
                'services' => '',
                'contact' => '',
            ],
            'resume_labels' => [
                'summary_heading' => 'Summary',
                'education_heading' => 'Education',
                'experience_heading' => 'Professional Experience',
            ],
            'service_details' => [
                'page_title' => 'Service Details',
                'heading' => '',
                'image_url' => '',
                'highlight_heading' => '',
                'highlight_body' => '',
                'paragraph' => '',
                'paragraph_2' => '',
                'checklist' => [],
                'sidebar_heading' => 'Services',
            ],
            'contact' => [
                'name_label' => 'Name',
                'email_label' => 'Email',
                'subject_label' => 'Subject',
                'message_label' => 'Message',
                'submit_label' => 'Send Message',
                'sending_label' => 'Sending...',
                'success_message' => 'Thanks! Your message has been received.',
                'error_message' => 'Something went wrong while sending your message. Please try again.',
                'fieldErrorRequired' => [],
                'name_placeholder' => 'Your name',
                'email_placeholder' => 'you@example.com',
                'subject_placeholder' => 'What is this about?',
                'message_placeholder' => 'Tell me about your project or question...',
            ],
        ];
    }

    public static function current(): self
    {
        return static::query()->first() ?? static::query()->create(static::defaults());
    }

    /**
     * Exact shape consumed by the public frontend (SiteSettings type).
     *
     * @return array<string, mixed>
     */
    public function toSiteArray(): array
    {
        $defaults = static::defaults();
        $result = [];

        foreach ($defaults as $group => $defaultValue) {
            $stored = $this->{$group};
            $result[$group] = is_array($stored)
                ? array_replace($defaultValue, $stored)
                : $defaultValue;
        }

        $result['meta']['keywords'] = array_values($result['meta']['keywords'] ?? []);
        $result['service_details']['checklist'] = array_values($result['service_details']['checklist'] ?? []);
        $result['footer']['show_credit'] = (bool) $result['footer']['show_credit'];

        return $result;
    }
}
