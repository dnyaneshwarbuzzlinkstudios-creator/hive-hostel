<?php

function seo_title($data = [])
{
    return esc(
        $data['meta_title']
        ?? $data['title']
        ?? 'The Hive Hostels GCC – Premium Student Accommodation'
    );
}

function seo_description($data = [])
{
    return esc(
        $data['meta_description']
        ?? $data['meta_desc']
        ?? 'Premium student accommodation across the Middle East with modern amenities and vibrant communities.'
    );
}

function seo_keywords($data = [])
{
    return esc(
        $data['meta_keyword']
        ?? 'student hostel, student accommodation, hive hostels, gcc'
    );
}
