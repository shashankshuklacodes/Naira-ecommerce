<style>
    footer {
        background: #ffffff;
        font-family: 'Roboto', sans-serif;
        color: #333;
        padding: 2.5rem 0 1.5rem;
        border-top: 1px solid #e5e5e5;
    }

    .footer-content {
        display: flex;
        flex-wrap: nowrap;
        justify-content: space-between;
        gap: 1rem;
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .footer-section {
        flex: 1 1 18%;
        min-width: 160px;
    }

    .contact-info {
        flex: 0 0 270px;
        text-align: right;
    }

    footer h6 {
        font-size: 1rem;
        font-weight: 700;
        color: #000;
        margin-bottom: 0.8rem;
        text-transform: uppercase;
    }

    footer ul {
        padding: 0;
        list-style: none;
    }

    footer ul li {
        margin-bottom: 0.3rem;
    }

    footer ul li a {
        color: #555;
        font-size: 0.85rem;
        text-decoration: none;
        transition: 0.3s ease;
    }

    footer ul li a:hover {
        color: #0056d6;
        padding-left: 5px;
    }

    /* CONTACT INFO - ICON + TEXT PERFECT ALIGNMENT */
    .contact-item {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 0.6rem;
        font-size: 0.82rem;
        margin-bottom: 0.5rem;
        line-height: 1.4;
        color: #444;
    }

    .contact-item i {
        font-size: 1.1rem;
        color: #0056d6;
        width: 20px;
        text-align: center;
        flex-shrink: 0;
    }

    .contact-item span {
        white-space: normal;
        overflow: hidden;
        text-overflow: unset;
    }

    .social-icons {
        display: flex;
        gap: 0.8rem;
        justify-content: flex-end;
        margin-top: 0.8rem;
    }

    .social-icons a {
        color: #000;
        font-size: 1.25rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #f8f9fa;
    }

    .social-icons a:hover {
        color: #fff;
        background: #0561ff;
        transform: translateY(-2px);
    }

    .footer-bottom {
        text-align: center;
        font-size: 0.78rem;
        color: #666;
        margin-top: 1.8rem;
        padding-top: 1rem;
        border-top: 1px solid #e5e5e5;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .footer-content {
            flex-wrap: wrap;
            text-align: center;
        }

        .footer-section,
        .contact-info {
            flex: 0 0 100%;
            text-align: center;
        }

        .contact-item {
            justify-content: center;
        }

        .social-icons {
            justify-content: center;
        }
    }

    @media (max-width: 576px) {
        footer h6 {
            font-size: 0.95rem;
        }

        footer ul li a {
            font-size: 0.8rem;
        }

        .contact-item {
            font-size: 0.78rem;
        }

        .contact-item i {
            font-size: 1rem;
        }

        .social-icons a {
            width: 32px;
            height: 32px;
            font-size: 1.1rem;
        }
    }
</style>

@php $footer = \App\Models\Footer::getData(); @endphp

<footer>
    <div class="container">
        <div class="footer-content">

            <!-- ABOUT -->
            <div class="footer-section">
                <h6>{{ $footer->about_title }}</h6>
                <ul>
                    @foreach ($footer->about_links ?? [] as $link)
                        <li>
                            @if ($link['url'])
                                <a href="{{ $link['url'] }}">{{ $link['text'] }}</a>
                            @else
                                <span class="text-muted">{{ $link['text'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- ACCOUNT -->
            <div class="footer-section">
                <h6>{{ $footer->account_title }}</h6>
                <ul>
                    @foreach ($footer->account_links ?? [] as $link)
                        <li>
                            @if ($link['url'])
                                <a href="{{ $link['url'] }}">{{ $link['text'] }}</a>
                            @else
                                <span class="text-muted">{{ $link['text'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- POLICY -->
            <div class="footer-section">
                <h6>{{ $footer->policy_title }}</h6>
                <ul>
                    @foreach ($footer->policy_links ?? [] as $link)
                        <li>
                            @if ($link['url'])
                                <a href="{{ $link['url'] }}">{{ $link['text'] }}</a>
                            @else
                                <span class="text-muted">{{ $link['text'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- SUPPORT -->
            <div class="footer-section">
                <h6>{{ $footer->support_title }}</h6>
                <ul>
                    @foreach ($footer->support_links ?? [] as $link)
                        <li>
                            @if ($link['url'])
                                <a href="{{ $link['url'] }}">{{ $link['text'] }}</a>
                            @else
                                <span class="text-muted">{{ $link['text'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- CONTACT + SOCIAL -->
            <div class="footer-section">

                <!-- Address -->
                <div class="contact-item">
                    <i class="bi {{ $footer->address_icon }}"></i>
                    <span>{{ $footer->address }}</span>
                </div>

                <!-- Email -->
                <div class="contact-item">
                    <i class="bi {{ $footer->email_icon }}"></i>
                    <span>{{ $footer->email }}</span>
                </div>

                <!-- Phone -->
                <div class="contact-item">
                    <i class="bi {{ $footer->phone_icon }}"></i>
                    <span>{{ $footer->phone }}</span>
                </div>

                <!-- SOCIAL ICONS – AB 100% DIKHENGI -->
                <div class="social-icons">
                    @if ($footer->facebook_url)
                        <a href="{{ $footer->facebook_url }}" target="_blank" aria-label="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                    @endif

                    @if ($footer->instagram_url)
                        <a href="{{ $footer->instagram_url }}" target="_blank" aria-label="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                    @endif

                    @if ($footer->twitter_url)
                        <a href="{{ $footer->twitter_url }}" target="_blank" aria-label="Twitter">
                            <i class="bi bi-twitter-x"></i> <!-- Latest Twitter X icon -->
                        </a>
                    @endif

                    @if ($footer->linkedin_url)
                        <a href="{{ $footer->linkedin_url }}" target="_blank" aria-label="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                    @endif
                </div>
            </div>

        </div>

        <div class="footer-bottom">
            {{ $footer->copyright }} Developed by <a href="https://optiflowtechnologies.com/">Optiflowtechnologies</a>
        </div>
    </div>
</footer>
