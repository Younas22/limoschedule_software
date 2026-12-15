@props(['section'])

@php $members = $section->team_members; @endphp

@if (! empty($members))
    <section class="ls-section ls-section--alt">
        <div class="ls-container">
            <x-section-head :eyebrow="__('Our team')" :heading="$section->heading" :subheading="$section->subheading" />

            <div class="ls-section-body ls-grid-4" x-data="{ armed: false, visible: false }" x-init="armed = true" x-intersect.once="visible = true">
                @foreach ($members as $index => $member)
                    <div class="ls-member reveal-up delay-{{ ($index % 6) + 1 }}" :class="{ 'reveal-armed': armed, 'is-visible': visible }">
                        <div class="ls-member__photo">
                            @if (! empty($member['photo']))
                                <x-lazy-image :src="asset('public/uploads/team/'.$member['photo'])" :alt="$member['name']" />
                            @else
                                <div class="ls-member__initial">{{ strtoupper(substr($member['name'] ?? '?', 0, 1)) }}</div>
                            @endif
                        </div>
                        <div class="ls-member__body">
                            <p class="ls-member__name">{{ $member['name'] ?? '' }}</p>
                            @if (! empty($member['role']))
                                <p class="ls-member__role">{{ $member['role'] }}</p>
                            @endif
                            @if (! empty($member['bio']))
                                <p class="ls-member__bio">{{ $member['bio'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
