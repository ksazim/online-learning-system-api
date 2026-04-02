<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    {{-- Page Title --}}
    <title>{{ $course->name }} - Online Course | eHaspatal</title>
    
    {{-- Basic Meta Tags --}}
    <meta name="description" content="{{ Str::limit($course->course_description, 160) }}">
    
    {{-- Course Image Logic --}}
    @php
        if ($course->course_image && (str_starts_with($course->course_image, 'http://') || str_starts_with($course->course_image, 'https://'))) {
            $imageUrl = $course->course_image;
        } elseif ($course->course_image) {
            $imageUrl = config('app.url') . '/' . ltrim($course->course_image, '/');
        } else {
            // Default image with course name
            $imageUrl = 'https://placehold.co/1200x630/667eea/ffffff/png?text=' . urlencode($course->name);
        }
        
        // Ensure HTTPS for Facebook
        $imageUrl = str_replace('http://', 'https://', $imageUrl);
        
        // Prepare course URL
        $courseUrl = config('app.url') . '/course/' . $course->slug;
    @endphp
    
    {{-- Open Graph / Facebook Meta Tags - ORDER MATTERS! --}}
    <meta property="og:title" content="{{ $course->name }} - Online Course | eHaspatal">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $courseUrl }}">
    <meta property="og:description" content="{{ Str::limit($course->course_description, 200) }}">
    <meta property="og:site_name" content="eHaspatal">
    
    {{-- Image tags - explicit and complete --}}
    <meta property="og:image" content="{{ $imageUrl }}">
    <meta property="og:image:url" content="{{ $imageUrl }}">
    <meta property="og:image:secure_url" content="{{ $imageUrl }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $course->name }} course preview">
    
    {{-- Additional Meta --}}
    <meta property="og:locale" content="en_US">
    
    @if(isset($course->instructor))
    <meta property="article:author" content="{{ $course->instructor->name }}">
    @endif
    
    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $course->name }} - Online Course">
    <meta name="twitter:description" content="{{ Str::limit($course->course_description, 200) }}">
    <meta name="twitter:image" content="{{ $imageUrl }}">
    
    {{-- Favicon --}}
    <link rel="icon" href="{{ config('app.url') }}/favicon.ico">
    
    {{-- Canonical URL --}}
    <link rel="canonical" href="{{ $frontendUrl }}/course/{{ $course->slug }}">
    
    {{-- Redirect to React App --}}
    <meta http-equiv="refresh" content="0;url={{ $frontendUrl }}/course/{{ $course->slug }}">
    
    <script>
        if (!/bot|crawler|spider|crawling/i.test(navigator.userAgent)) {
            window.location.href = "{{ $frontendUrl }}/course/{{ $course->slug }}";
        }
    </script>
    
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            text-align: center;
            background: white;
            padding: 3rem 2rem;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            margin: 1rem;
        }
        
        h1 {
            color: #333;
            font-size: 1.75rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }
        
        .instructor {
            color: #667eea;
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .loading {
            color: #666;
            font-size: 1rem;
            margin-bottom: 1.5rem;
        }
        
        .spinner {
            width: 50px;
            height: 50px;
            margin: 0 auto 1.5rem;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        a {
            display: inline-block;
            color: white;
            background: #667eea;
            padding: 0.75rem 2rem;
            text-decoration: none;
            border-radius: 0.5rem;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        a:hover {
            background: #5568d3;
        }
        
        .debug-info {
            margin-top: 2rem;
            padding: 1rem;
            background: #f3f4f6;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            color: #666;
            text-align: left;
        }
        
        .debug-info code {
            background: #e5e7eb;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="spinner"></div>
        <h1>{{ $course->name }}</h1>
        @if(isset($course->instructor))
        <p class="instructor">Instructor: {{ $course->instructor->name }}</p>
        @endif
        <p class="loading">Redirecting to course page...</p>
        <a href="{{ $frontendUrl }}/course/{{ $course->slug }}">Click here if not redirected automatically</a>
        
        @if(config('app.debug'))
        <div class="debug-info">
            <strong>Debug Info:</strong><br>
            <small>
                OG Title: <code>{{ $course->name }}</code><br>
                OG Image: <code>{{ $imageUrl }}</code><br>
                OG URL: <code>{{ $courseUrl }}</code><br>
                <br>
                <strong>Test Facebook Sharing:</strong><br>
                Visit: <a href="https://developers.facebook.com/tools/debug/" target="_blank">Facebook Debugger</a>
            </small>
        </div>
        @endif
    </div>
</body>
</html>