---
title: Laravel PHP Web Framework
lang: en
---

@extends('_layouts.master')

@section('meta')
    @include('_layouts._partials._index_meta', [
        'image' => 'books',
        'description' => "Nuruzzaman Milon's first book on Laravel PHP Web Framework.",
    ])
@endsection

@section('body')
    <div class="shell">
        <div class="page-head">
            <p class="eyebrow">Book — Bengali</p>
            <h1>Laravel PHP Web Framework</h1>
            <p class="sub"><span lang="bn">লারাভেল পিএইচপি ওয়েব ফ্রেমওয়ার্ক</span> · Dimik Prokashoni · Two editions</p>
            <p class="book-sub">ISBN 978-984-33-9190-2</p>
        </div>

        <section class="section">
            <h2 class="section-label">01 — Why</h2>
            <div class="section-body">
                <p>I heard a question very often, "Brother, I have learned PHP, but writing PHP inside HTML is not the pleasant thing to me." Or, "Which PHP framework should I learn?" In these type of scenario, my general answer is Laravel. Now, the question is why Laravel? You can answer it in many ways, even I have a <a href="/post/why-you-should-consider-laravel-as-your-go-to-framework-of-choice">blogpost</a> on that. But the short answer is Laravel uses the cutting age techniques and best practices of PHP. Though this bit of information is true for some other PHP frameworks as well, my personal preference is Laravel, especially for its beautiful syntax.</p>
                <p>Now the question is why I decided to write a book? I heard a complain so many times, that I am really sick of it. And it is, we don't have a good resource on Bengali for Laravel. All the resources are in English. I have taken a lot of help from the Bangladeshi community but didn't return them anything significant. This actually encourages me to write a book on Laravel.</p>
            </div>
        </section>

        <section class="section">
            <h2 class="section-label">02 — Preface</h2>
            <div class="section-body is-wide">
                <div class="book-row">
                    <img class="book-cover" src="/assets/images/book/laravel-php-web-framework/cover_1st_edition-400.webp" width="400" height="517" loading="lazy" decoding="async" alt="1st Edition Cover">
                    <div>
                        <h2 class="book-title">About the Book</h2>
                        <p class="book-sub">First edition · 2015 · May</p>
                        <p class="book-desc" lang="bn">প্রায়শই আমাকে একটা কথা শুনতে হয়, ভাই পিএইচপি তো শিখেছি, কিন্তু এইচটিএমএল ট্যাগের ভেতর পিএইচপি কোড লিখতে ভালো লাগে না। অথবা, ভাইয়া পিএইচপির কোন ফ্রেমওয়ার্ক শিখলে ভাল হবে? এ ধরনের উত্তরে আমি এখন লারাভেল ফ্রেমওয়ার্ক শেখার পরামর্শ দেই। প্রশ্ন হচ্ছে কেন লারাভেল? এর উত্তরে অনেক কথাই বলা যায়, তবে এককথায় বলতে গেলে লারাভেল পিএইচপির কাটিং এজ টেকনিকগুলি ব্যবহার করে। এছাড়াও অনেক আরো অনেক উল্লেখযোগ্য ফিচার রয়েছে যা অন্য পিএইচপি ফ্রেমওয়ার্কগুলিতে নেই। যদিও এই কথা সিম্ফোনীর ক্ষেত্রেও প্রযোজ্য, কিন্তু আমি নিজে ব্যক্তিগতভাবে লারাভেল খুব পছন্দ করি।</p>
                        <p class="book-desc" lang="bn">এবার কথা হচ্ছে কেন লারাভেলের উপর বই লেখার সিদ্ধান্ত নিলাম। প্রায়ই শুনতে হয় নেটে লারাভেলের ভালো কোন বাংলা টিউটোরিয়াল বা রিসোর্স নাই। যা আছে সবই ইংরেজিতে। এছাড়া কমিউনিটি থেকে সারাজীবন বিভিন্ন সাহায্য সহযোগীতা নিয়েই গেলাম, কিন্তু উল্লেখ করার মত কিছুই দিতে পারি নি। তাই এ দায়বন্ধতা থেকেই লারাভেলের উপর বই লিখতে উৎসাহিত হয়েছি।</p>
                        <p class="book-desc" lang="bn">আমি লারাভেল ফ্রেমওয়ার্কে কাজ করি খুব বেশি দিন হয় নি। লারাভেলের বয়সও খুব বেশি না, মাত্র বছর চারেক। আমার সাথে লারাভেলের পরিচয় বছর দুয়েক হলো, আর বছর খানেক ধরে প্রফেশনাল কাজে লারাভেল ব্যবহার করছি। আমি লারাভেল শেখা শুরু করেছি লারাভেল ৪.০ থেকে। এরপর ৪.১, ৪.২ দেখলাম। যদিও প্রফেশনালি লারাভেল ৪.২ দিয়েই শুরু করেছি। এরপরই এলো লারাভেল ৫.০, এই ভার্সনে কিছু উল্লেখযোগ্য পরিবর্তন এসেছে যেমন নতুন সিম্ফোনীর মত ডিরেক্টরি স্ট্রাকচার, নতুন ফরম ভ্যালিডেশন, ফিল্টারিংয়ের পরিবর্তে মিডলওয়্যার ইত্যাদি। এছাড়াও আমি যদি ভুল করে না থাকি তাহলে লারাভেল ৫.০ ই হল প্রথম পিএইচপি ফ্রেমওয়ার্ক যেটা ১০০ ভাগ psr-4 কম্পিটেবল। তাই শুরু যখন করবো নতুনটা দিয়ে করাই ভালো মনে হলো আমার কাছে।</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-label">03 — Second Edition</h2>
            <div class="section-body is-wide">
                <div class="book-row">
                    <img class="book-cover" src="/assets/images/book/laravel-php-web-framework/cover_2nd_edition-400.webp" width="400" height="522" loading="lazy" decoding="async" alt="2nd Edition Cover">
                    <div>
                        <h2 class="book-title">Second Edition</h2>
                        <p class="book-sub">2016 · August</p>
                        <p class="book-desc" lang="bn">বইটার দ্বিতীয় সংস্করণ বের হয়েছে। এটা আমার প্রথম বই ছিল। তাই প্রথম সংস্করনে অনেকগুলো ভুল-ত্রুটি ছিল। কিছু ফরম্যাটিং ভুল ছিল, সবচেয়ে মারাত্মক যে ভুল ছিল সেটা হলো, কোডের একটা অংশ মিসিং ছিল। অনেক ভালোবাসা পেয়েছি বইটার জন্য আপনাদের কাছ থেকে। সবাই খুব উৎসাহ দিয়েছে, ভালো ভালো মন্তব্য পেয়েছি। দুই-একটা যে বাজে মন্তব্য পাই নি, তা না, তবে সেগুলিকে আমি এই সংস্করনে ঠিক করার চেষ্টা করেছি।</p>
                        <p class="book-desc" lang="bn">সবচেয়ে বড় যে অভিযোগ ছিল বইটা নিয়ে, সেটাই এবার দূর করা হয়েছে। কোডের ব্যাখ্যা সহ একটি পূর্ণাঙ্গ প্রজেক্ট যুক্ত করা হয়েছে। এছাড়া লারাভেলের নতুন নতুন অনেক ফিচারের বর্ণনা এবং ব্যবহারবিধিও যোগ করা হয়েছে। আগামী সপ্তাহে লারাভেল ৫.৩ রিলিজ পাবে। এই বইয়ে যে অংশগুলো কভার করা হয়েছে, সেগুলি পুরোপুরি লারাভেল ৫.৩ এর সাথে সামঞ্জস্যপূর্ণ। তবে প্রজেক্টে আমি লারাভেল ৫.১ ব্যবহার করেছি। এর কারন, লারাভেল ৫.১ লং টার্ম সাপোর্ট ভার্সন। এ কারনে এটি রিয়েল লাইফ প্রজেক্ট করার ক্ষেত্রে সবচেয়ে উপযুক্ত।</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 class="section-label">04 — Details</h2>
            <div class="section-body is-wide">
                <dl class="spec-list">
                    <div class="spec-row">
                        <dt class="spec-key">Title</dt>
                        <dd class="spec-val" lang="bn">লারাভেল পিএইচপি ওয়েব ফ্রেমওয়ার্ক</dd>
                    </div>

                    <div class="spec-row">
                        <dt class="spec-key">Publisher</dt>
                        <dd class="spec-val" lang="bn">দ্বিমিক প্রকাশনী</dd>
                    </div>

                    <div class="spec-row">
                        <dt class="spec-key">Editions</dt>
                        <dd class="spec-val" lang="bn">
                            <span class="spec-line">১ম সংস্করণের প্রকাশ: <span class="spec-meta">মে, ২০১৫</span></span>
                            <span class="spec-line">২য় সংস্করণের প্রকাশ: <span class="spec-meta">আগস্ট, ২০১৬</span></span>
                        </dd>
                    </div>

                    <div class="spec-row">
                        <dt class="spec-key">In store</dt>
                        <dd class="spec-val" lang="bn">
                            <span class="spec-line">হক লাইব্রেরি <span class="spec-meta">নীলক্ষেত, ঢাকা। (০১৮২০-১৫৭১৮১)</span></span>
                            <span class="spec-line">মানিক লাইব্রেরি <span class="spec-meta">নীলক্ষেত, ঢাকা। (০১৭৩৫-৭৪২৯০৮)</span></span>
                        </dd>
                    </div>

                    <div class="spec-row">
                        <dt class="spec-key">Order online</dt>
                        <dd class="spec-val">
                            <span class="spec-line"><a href="https://www.rokomari.com/book/100634">rokomari.com/book/100634</a></span>
                            <span class="spec-line spec-meta" lang="bn">ফোন: ১৬২৯৭</span>
                        </dd>
                    </div>
                </dl>
            </div>
        </section>

        @include('_layouts._partials._back_to_home_link', [
            'href' => '/books',
            'label' => 'Back to Books',
        ])
    </div>
@endsection
