<!-- resources/views/admin-panel/homepage/footer.blade.php -->
@extends('adminLayouts.a-masterLayout')

@section('adminContent')
    <div class="main-container">
        <div class="xs-pd-20-10 pd-ltr-20">
            <div class="title pb-20 text-center">
                <h2 class="h3 mb-0">Footer Settings</h2>
                <p class="mt-2 text-muted">Edit headings, icons, links, contact & social media</p>
            </div>

            @if (session('success'))
                <div id="success-alert" class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <script>
                    setTimeout(() => document.getElementById('success-alert')?.remove(), 4000);
                </script>
            @endif

            <div class="card-box p-4">
                <form action="{{ route('admin.footer.store') }}" method="POST">
                    @csrf

                    <!-- CONTACT INFO – 3 SEPARATE LINES -->
                    <div class="border rounded p-4 mb-4 bg-light">
                        <h5 class="text-primary mb-4">Contact Information</h5>

                        <!-- Address -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-flex align-items-center mb-2">
                                <i
                                    class="bi {{ old('address_icon', $footer->address_icon ?? 'bi-geo-alt-fill') }} me-2"></i>
                                Address
                            </label>
                            <div class="input-group">
                                <input type="text" name="address" class="form-control"
                                    value="{{ old('address', $footer->address) }}" placeholder="Full address" required>
                                <input type="text" name="address_icon" class="form-control"
                                    value="{{ old('address_icon', $footer->address_icon ?? 'bi-geo-alt-fill') }}"
                                    placeholder="bi-geo-alt-fill" required>
                            </div>
                            <small class="text-muted">Icon class only (e.g., bi-geo-alt-fill)</small>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-flex align-items-center mb-2">
                                <i class="bi {{ old('email_icon', $footer->email_icon ?? 'bi-envelope-fill') }} me-2"></i>
                                Email
                            </label>
                            <div class="input-group">
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $footer->email) }}" placeholder="hello@example.com" required>
                                <input type="text" name="email_icon" class="form-control"
                                    value="{{ old('email_icon', $footer->email_icon ?? 'bi-envelope-fill') }}"
                                    placeholder="bi-envelope-fill" required>
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="mb-4">
                            <label class="form-label fw-bold d-flex align-items-center mb-2">
                                <i class="bi {{ old('phone_icon', $footer->phone_icon ?? 'bi-telephone-fill') }} me-2"></i>
                                Phone
                            </label>
                            <div class="input-group">
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', $footer->phone) }}" placeholder="+91 9876543210" required>
                                <input type="text" name="phone_icon" class="form-control"
                                    value="{{ old('phone_icon', $footer->phone_icon ?? 'bi-telephone-fill') }}"
                                    placeholder="bi-telephone-fill" required>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION HEADINGS -->
                    <div class="border rounded p-4 mb-4 bg-light">
                        <h5 class="text-primary mb-4">Section Headings</h5>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-bold">About</label>
                                <input type="text" name="about_title" class="form-control"
                                    value="{{ old('about_title', $footer->about_title ?? 'ABOUT') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Account</label>
                                <input type="text" name="account_title" class="form-control"
                                    value="{{ old('account_title', $footer->account_title ?? 'ACCOUNT') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Policy</label>
                                <input type="text" name="policy_title" class="form-control"
                                    value="{{ old('policy_title', $footer->policy_title ?? 'POLICY') }}" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-bold">Support</label>
                                <input type="text" name="support_title" class="form-control"
                                    value="{{ old('support_title', $footer->support_title ?? 'SUPPORT') }}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media (Optional) -->
                    <div class="border rounded p-4 mb-4 bg-light">
                        <h5 class="text-primary mb-3">Social Media (Optional)</h5>

                        <!-- Row 1: Facebook + Instagram -->
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold d-flex align-items-center">
                                    <i
                                        class="bi bi-{{ str_replace('bi-', '', old('facebook_icon', $footer->facebook_icon ?? 'facebook')) }} me-2"></i>
                                    Facebook
                                </label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="facebook_url" class="form-control"
                                        value="{{ old('facebook_url', $footer->facebook_url ?? '#') }}"
                                        placeholder="https://facebook.com/... or #">
                                    <input type="text" name="facebook_icon" class="form-control"
                                        value="{{ old('facebook_icon', str_replace('bi-', '', $footer->facebook_icon ?? 'facebook')) }}"
                                        placeholder="facebook">
                                </div>
                                <small class="text-muted">Use <code>#</code> or leave blank to hide</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold d-flex align-items-center">
                                    <i
                                        class="bi bi-{{ str_replace('bi-', '', old('instagram_icon', $footer->instagram_icon ?? 'instagram')) }} me-2"></i>
                                    Instagram
                                </label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="instagram_url" class="form-control"
                                        value="{{ old('instagram_url', $footer->instagram_url ?? '#') }}"
                                        placeholder="https://instagram.com/... or #">
                                    <input type="text" name="instagram_icon" class="form-control"
                                        value="{{ old('instagram_icon', str_replace('bi-', '', $footer->instagram_icon ?? 'instagram')) }}"
                                        placeholder="instagram">
                                </div>
                                <small class="text-muted">Use <code>#</code> or leave blank to hide</small>
                            </div>
                        </div>

                        <!-- Row 2: Twitter + LinkedIn -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold d-flex align-items-center">
                                    <i
                                        class="bi bi-{{ str_replace('bi-', '', old('twitter_icon', $footer->twitter_icon ?? 'twitter-x')) }} me-2"></i>
                                    Twitter
                                </label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="twitter_url" class="form-control"
                                        value="{{ old('twitter_url', $footer->twitter_url ?? '#') }}"
                                        placeholder="https://twitter.com/... or #">
                                    <input type="text" name="twitter_icon" class="form-control"
                                        value="{{ old('twitter_icon', str_replace('bi-', '', $footer->twitter_icon ?? 'twitter-x')) }}"
                                        placeholder="twitter-x">
                                </div>
                                <small class="text-muted">Use <code>#</code> or leave blank to hide</small>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold d-flex align-items-center">
                                    <i
                                        class="bi bi-{{ str_replace('bi-', '', old('linkedin_icon', $footer->linkedin_icon ?? 'linkedin')) }} me-2"></i>
                                    LinkedIn
                                </label>
                                <div class="input-group input-group-sm">
                                    <input type="text" name="linkedin_url" class="form-control"
                                        value="{{ old('linkedin_url', $footer->linkedin_url ?? '#') }}"
                                        placeholder="https://linkedin.com/... or #">
                                    <input type="text" name="linkedin_icon" class="form-control"
                                        value="{{ old('linkedin_icon', str_replace('bi-', '', $footer->linkedin_icon ?? 'linkedin')) }}"
                                        placeholder="linkedin">
                                </div>
                                <small class="text-muted">Use <code>#</code> or leave blank to hide</small>
                            </div>
                        </div>
                    </div>

                    <!-- COPYRIGHT -->
                    <div class="border rounded p-4 mb-4 bg-light">
                        <h5 class="text-primary mb-3">Copyright</h5>
                        <input type="text" name="copyright" class="form-control"
                            value="{{ old('copyright', $footer->copyright ?? '© 2025 E-Com. All rights reserved.') }}"
                            required>
                    </div>

                    <!-- FOOTER LINKS – 2 + 2 -->
                    <div class="row g-4">

                        <!-- ABOUT + ACCOUNT -->
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light mb-3">
                                <h6 class="text-primary">{{ $footer->about_title ?? 'About' }} Links</h6>
                                <div id="about-links">
                                    @foreach (old('about_links', $footer->about_links ?? []) as $index => $link)
                                        <div class="input-group mb-2 link-item">
                                            <input type="text" name="about_links[{{ $index }}][text]"
                                                class="form-control" value="{{ $link['text'] ?? '' }}"
                                                placeholder="Text" required>
                                            <input type="text" name="about_links[{{ $index }}][url]"
                                                class="form-control" value="{{ $link['url'] ?? '' }}"
                                                placeholder="https:// or #" required>
                                            <button type="button"
                                                class="btn btn-danger btn-sm remove-link">Remove</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary add-link"
                                    data-target="about-links">
                                    Add Link
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light mb-3">
                                <h6 class="text-primary">{{ $footer->account_title ?? 'Account' }} Links</h6>
                                <div id="account-links">
                                    @foreach (old('account_links', $footer->account_links ?? []) as $index => $link)
                                        <div class="input-group mb-2 link-item">
                                            <input type="text" name="account_links[{{ $index }}][text]"
                                                class="form-control" value="{{ $link['text'] ?? '' }}"
                                                placeholder="Text" required>
                                            <input type="text" name="account_links[{{ $index }}][url]"
                                                class="form-control" value="{{ $link['url'] ?? '' }}"
                                                placeholder="https:// or #" required>
                                            <button type="button"
                                                class="btn btn-danger btn-sm remove-link">Remove</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary add-link"
                                    data-target="account-links">
                                    Add Link
                                </button>
                            </div>
                        </div>

                        <!-- POLICY + SUPPORT -->
                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light mb-3">
                                <h6 class="text-primary">{{ $footer->policy_title ?? 'Policy' }} Links</h6>
                                <div id="policy-links">
                                    @foreach (old('policy_links', $footer->policy_links ?? []) as $index => $link)
                                        <div class="input-group mb-2 link-item">
                                            <input type="text" name="policy_links[{{ $index }}][text]"
                                                class="form-control" value="{{ $link['text'] ?? '' }}"
                                                placeholder="Text" required>
                                            <input type="text" name="policy_links[{{ $index }}][url]"
                                                class="form-control" value="{{ $link['url'] ?? '' }}"
                                                placeholder="https:// or #" required>
                                            <button type="button"
                                                class="btn btn-danger btn-sm remove-link">Remove</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary add-link"
                                    data-target="policy-links">
                                    Add Link
                                </button>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="border rounded p-3 bg-light mb-3">
                                <h6 class="text-primary">{{ $footer->support_title ?? 'Support' }} Links</h6>
                                <div id="support-links">
                                    @foreach (old('support_links', $footer->support_links ?? []) as $index => $link)
                                        <div class="input-group mb-2 link-item">
                                            <input type="text" name="support_links[{{ $index }}][text]"
                                                class="form-control" value="{{ $link['text'] ?? '' }}"
                                                placeholder="Text" required>
                                            <input type="text" name="support_links[{{ $index }}][url]"
                                                class="form-control" value="{{ $link['url'] ?? '' }}"
                                                placeholder="https:// or #" required>
                                            <button type="button"
                                                class="btn btn-danger btn-sm remove-link">Remove</button>
                                        </div>
                                    @endforeach
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary add-link"
                                    data-target="support-links">
                                    Add Link
                                </button>
                            </div>
                        </div>

                    </div>

                    <!-- SUBMIT -->
                    <div class="text-center mt-5">
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            Save Footer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        let linkIndex = {
            'about-links': {{ count(old('about_links', $footer->about_links ?? [])) }},
            'account-links': {{ count(old('account_links', $footer->account_links ?? [])) }},
            'policy-links': {{ count(old('policy_links', $footer->policy_links ?? [])) }},
            'support-links': {{ count(old('support_links', $footer->support_links ?? [])) }}
        };

        document.querySelectorAll('.add-link').forEach(btn => {
            btn.addEventListener('click', function() {
                const target = this.getAttribute('data-target');
                const index = linkIndex[target]++;
                const template = `
                <div class="input-group mb-2 link-item">
                    <input type="text" name="${target}[${index}][text]" class="form-control" placeholder="Link Text" required>
                    <input type="text" name="${target}[${index}][url]" class="form-control" placeholder="https://example.com or #" required>
                    <button type="button" class="btn btn-danger btn-sm remove-link">Remove</button>
                </div>`;
                document.getElementById(target).insertAdjacentHTML('beforeend', template);
            });
        });

        document.addEventListener('click', e => {
            if (e.target && e.target.classList.contains('remove-link')) {
                e.target.closest('.link-item').remove();
            }
        });
    </script>
@endsection
