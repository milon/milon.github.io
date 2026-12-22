---
title: CV
---

@extends('_layouts.master')

@section('meta')
    @include('_layouts._partials._cv_meta', [
        'description' => "Curriculum Vitae of Nuruzzaman Milon — Engineering Tech Lead in Vancouver, BC.",
    ])
    <link rel="stylesheet" href="{{ vite('source/_assets/sass/cv.scss') }}">
    <link rel="alternate" type="text/markdown" title="Markdown CV" href="/cv.md">
@endsection

@section('body')
    @php
        $contact = $page->contact;
        $cv = $page->cv;
        $downloads = $page->barcodeStats['downloadsTotalLabel'] ?? '15M+';
    @endphp
    <div class="shell">
        <div class="page-head">
            <p class="eyebrow">Document</p>
            <h1>Curriculum Vitae</h1>
            <p class="sub">{{ $cv['headline'] }}</p>
            <p class="cv-actions">
                <a class="btn-ghost" href="/assets/pdf/Nuruzzaman_Milon_cv.pdf" download>↓ Download PDF</a>
                <a class="btn-ghost" href="/cv.md">Markdown →</a>
            </p>
        </div>

        <article class="cv">
            <header class="cv-identity">
                <h2 class="cv-name">{{ $cv['name'] }}</h2>
                <p class="cv-location">{{ $cv['location'] }}</p>
                <ul class="cv-links">
                    <li><a href="{{ $contact['emailMailto'] }}">{{ $contact['email'] }}</a></li>
                    <li><a href="{{ $contact['websiteUrl'] }}">{{ $contact['website'] }}</a></li>
                    <li><a href="{{ $contact['linkedinPath'] }}">LinkedIn</a></li>
                    <li><a href="/github">GitHub</a></li>
                    <li><a href="{{ $contact['xPath'] }}">X</a></li>
                </ul>
            </header>

            <section class="section">
                <h2 class="section-label">01 — Summary</h2>
                <div class="section-body">
                    <p>{{ $cv['summary'] }}</p>
                </div>
            </section>

            <section class="section">
                <h2 class="section-label">02 — Experience</h2>
                <div class="section-body is-wide">
                    @foreach ($cv['experience'] as $org)
                        <div class="cv-org">
                            <div class="cv-org-head">
                                <h3 class="cv-org-name">{{ $org['org'] }}</h3>
                                @if (! empty($org['place']))
                                    <span class="cv-org-place">{{ $org['place'] }}</span>
                                @endif
                            </div>

                            @foreach ($org['roles'] as $role)
                                <div class="cv-role">
                                    <div class="cv-role-head">
                                        <h4 class="cv-role-title">{{ $role['title'] }}</h4>
                                        <span class="cv-role-dates">{{ $role['dates'] }}</span>
                                    </div>
                                    <ul class="cv-bullets">
                                        @foreach ($role['bullets'] as $bullet)
                                            <li>{{ $bullet }}</li>
                                        @endforeach
                                    </ul>
                                    @if (! empty($role['tech']))
                                        <p class="cv-tech">{{ $role['tech'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="section">
                <h2 class="section-label">03 — Education</h2>
                <div class="section-body is-wide">
                    <div class="cv-org">
                        <div class="cv-org-head">
                            <h3 class="cv-org-name">{{ $cv['education']['school'] }}</h3>
                            <span class="cv-org-place">{{ $cv['education']['place'] }}</span>
                        </div>
                        <div class="cv-role">
                            <div class="cv-role-head">
                                <h4 class="cv-role-title">{{ $cv['education']['degree'] }}</h4>
                            </div>
                            <ul class="cv-bullets">
                                @foreach ($cv['education']['bullets'] as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <section class="section">
                <h2 class="section-label">04 — Books</h2>
                <div class="section-body is-wide">
                    @foreach ($cv['books'] as $book)
                        <div class="cv-role">
                            <div class="cv-role-head">
                                <h3 class="cv-role-title"><a href="{{ $book['href'] }}">{{ $book['title'] }}</a></h3>
                                <span class="cv-role-dates">{{ $book['dates'] }}</span>
                            </div>
                            <p class="cv-meta">{{ $book['meta'] }}</p>
                            <ul class="cv-bullets">
                                @foreach ($book['bullets'] as $bullet)
                                    <li>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="section">
                <h2 class="section-label">05 — Skills</h2>
                <div class="section-body is-wide">
                    <dl class="spec-list">
                        @foreach ($cv['skills'] as $skill)
                            <div class="spec-row">
                                <dt class="spec-key">{{ $skill['key'] }}</dt>
                                <dd class="spec-val">{{ $skill['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </section>

            <section class="section">
                <h2 class="section-label">06 — Certifications</h2>
                <div class="section-body is-wide">
                    <ul class="cv-bullets">
                        @foreach ($cv['certifications'] as $cert)
                            <li>{{ $cert }}</li>
                        @endforeach
                    </ul>
                </div>
            </section>

            <section class="section">
                <h2 class="section-label">07 — More</h2>
                <div class="section-body is-wide">
                    <dl class="spec-list">
                        <div class="spec-row">
                            <dt class="spec-key">Languages</dt>
                            <dd class="spec-val">{{ $cv['spokenLanguages'] }}</dd>
                        </div>
                        <div class="spec-row">
                            <dt class="spec-key">Community</dt>
                            <dd class="spec-val">
                                <span class="spec-line"><a href="/open-source">Open-source packages</a> with {{ $downloads }} downloads</span>
                                @foreach ($cv['community'] as $line)
                                    <span class="spec-line">{{ $line }}</span>
                                @endforeach
                            </dd>
                        </div>
                    </dl>
                </div>
            </section>
        </article>
    </div>
@endsection
