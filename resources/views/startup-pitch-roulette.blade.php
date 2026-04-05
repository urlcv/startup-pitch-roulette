@push('head')
<style>
[x-cloak] { display: none !important; }

.spr-component {
    container-type: inline-size;
}

.spr-shell {
    --spr-ink: #0f172a;
    --spr-muted: #475569;
    --spr-border: rgba(148, 163, 184, 0.28);
    --spr-rose: #fb7185;
    --spr-orange: #fb923c;
    --spr-gold: #facc15;
    --spr-emerald: #34d399;
    background:
        radial-gradient(circle at top left, rgba(251, 113, 133, 0.16), transparent 34%),
        radial-gradient(circle at top right, rgba(250, 204, 21, 0.16), transparent 28%),
        linear-gradient(180deg, #fffdf8 0%, #ffffff 100%);
}

.spr-wheel {
    background:
        radial-gradient(circle at center, rgba(255, 255, 255, 0.92) 0 28%, rgba(255, 255, 255, 0.12) 28% 30%, transparent 30%),
        conic-gradient(from 0deg, #fb7185 0deg 120deg, #fb923c 120deg 240deg, #facc15 240deg 360deg);
    box-shadow:
        inset 0 0 0 10px rgba(255, 255, 255, 0.74),
        0 20px 48px rgba(15, 23, 42, 0.14);
}

.spr-wheel-label {
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
}

.spr-wheel-frame {
    transition:
        transform 1800ms cubic-bezier(0.14, 0.88, 0.18, 1),
        filter 240ms ease;
}

.spr-copy-area {
    white-space: pre-wrap;
    word-break: break-word;
}

.spr-results-glow {
    box-shadow:
        0 0 0 1px rgba(251, 146, 60, 0.18),
        0 28px 68px rgba(15, 23, 42, 0.08);
}

.spr-attention {
    animation: sprPulse 1.4s ease-in-out infinite;
}

.spr-float {
    animation: sprFloat 1.6s ease-in-out infinite;
}

@keyframes sprPulse {
    0%, 100% { box-shadow: 0 0 0 0 rgba(15, 23, 42, 0.14); }
    50% { box-shadow: 0 0 0 10px rgba(15, 23, 42, 0); }
}

@keyframes sprFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(4px); }
}

.spr-mode-grid,
.spr-label-grid,
.spr-summary-grid {
    display: grid;
    gap: 0.75rem;
    grid-template-columns: repeat(auto-fit, minmax(9rem, 1fr));
}

.spr-hero,
.spr-results-primary,
.spr-results-secondary {
    display: grid;
    gap: 1rem;
}

@container (min-width: 68rem) {
    .spr-hero {
        grid-template-columns: minmax(0, 1.05fr) minmax(20rem, 1fr);
        align-items: start;
    }

    .spr-results-primary {
        grid-template-columns: minmax(0, 1.3fr) minmax(18rem, 0.7fr);
    }

    .spr-results-secondary {
        grid-template-columns: minmax(0, 1.2fr) minmax(18rem, 0.8fr);
    }
}

@container (max-width: 52rem) {
    .spr-mode-grid {
        grid-template-columns: 1fr;
    }

    .spr-label-grid,
    .spr-summary-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@container (max-width: 36rem) {
    .spr-label-grid,
    .spr-summary-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush

<div x-data="startupPitchRoulette()" x-init="init()" x-cloak class="spr-component space-y-6">
    <div class="spr-shell rounded-3xl border p-6 sm:p-8" style="border-color: var(--spr-border);">
        <div class="spr-hero">
            <div class="space-y-5">
                <div class="space-y-3">
                    <div class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-white/90 px-3 py-1 text-xs font-semibold uppercase tracking-[0.18em] text-rose-600">
                        Startup satire for hiring teams
                    </div>
                    <div class="space-y-2">
                        <h2 class="text-3xl font-black tracking-tight text-slate-900 sm:text-4xl">Spin the workplace startup wheel.</h2>
                        <p class="max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">
                            Every spin mashes together a recruiting problem, an overbuilt solution, and a monetisation plan that should never survive due diligence.
                        </p>
                    </div>
                </div>

                <div class="spr-mode-grid">
                    <template x-for="option in modeOptions" :key="option.id">
                        <button
                            type="button"
                            @click="setMode(option.id)"
                            class="rounded-2xl border px-4 py-4 text-left transition-all"
                            :class="mode === option.id
                                ? 'border-slate-900 bg-slate-900 text-white shadow-lg shadow-slate-900/15'
                                : 'border-slate-200 bg-white/90 text-slate-700 hover:-translate-y-0.5 hover:border-slate-300'"
                        >
                            <div class="text-xs font-semibold uppercase tracking-[0.2em]" x-text="option.kicker"></div>
                            <div class="mt-2 text-lg font-bold" x-text="option.label"></div>
                            <div class="mt-1 text-xs leading-5 opacity-80" x-text="option.hint"></div>
                        </button>
                    </template>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white/85 p-4 shadow-sm">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <button
                            type="button"
                            @click="spin()"
                            :disabled="spinning"
                            class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800 disabled:cursor-wait disabled:opacity-70"
                            :class="!result ? 'spr-attention' : ''"
                        >
                            <span x-text="spinning ? 'Spinning...' : (result ? 'Spin again' : 'Spin the wheel')"></span>
                        </button>

                        <label class="flex items-start gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700">
                            <input
                                type="checkbox"
                                x-model="pollEnabled"
                                @change="handlePollToggle()"
                                class="mt-0.5 h-4 w-4 rounded border-slate-300 text-slate-900 focus:ring-slate-500"
                            >
                            <span>
                                <span class="block font-semibold text-slate-900">Include funding poll</span>
                                <span class="mt-0.5 block text-xs text-slate-500">Adds a yes/no CTA to the LinkedIn copy and result panel.</span>
                            </span>
                        </label>
                    </div>

                    <div class="mt-3 flex flex-wrap items-center gap-2 text-xs text-slate-500">
                        <span class="rounded-full bg-slate-100 px-3 py-1 font-medium text-slate-600">Shareable seed</span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 font-medium text-slate-600">Fake valuation</span>
                        <span class="rounded-full bg-slate-100 px-3 py-1 font-medium text-slate-600">LinkedIn-ready output</span>
                    </div>
                </div>

                <div class="rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm leading-6 text-blue-900">
                    <span class="font-semibold">Tip:</span>
                    Every result is seeded. Copy the share link to send someone the exact same catastrophic business idea.
                </div>
            </div>

            <div class="mx-auto w-full max-w-md">
                <div class="relative mx-auto aspect-square w-full max-w-[22rem]">
                    <div class="absolute inset-x-1/2 top-0 z-20 h-0 w-0 -translate-x-1/2 border-x-[18px] border-b-[28px] border-x-transparent border-b-slate-900"></div>
                    <div
                        class="spr-wheel spr-wheel-frame absolute inset-0 rounded-full"
                        :class="spinning ? 'scale-[1.03] saturate-[1.05]' : 'scale-100'"
                        :style="`transform: rotate(${wheelRotation}deg)`"
                    ></div>
                    <div class="absolute inset-6 rounded-full border border-white/60"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <div class="spr-wheel-label rounded-full border border-white/70 bg-white/90 px-6 py-5 text-center backdrop-blur">
                            <div class="text-[11px] font-semibold uppercase tracking-[0.24em] text-slate-500" x-text="currentMode.kicker"></div>
                            <div class="mt-2 text-xl font-black tracking-tight text-slate-900" x-text="spinning ? 'Generating' : (result ? currentMode.label : 'Ready to spin')"></div>
                            <div class="mt-1 max-w-[10rem] text-xs leading-5 text-slate-500" x-text="spinning ? 'Raising a round nobody should lead.' : currentMode.hint"></div>
                        </div>
                    </div>
                </div>

                <div class="spr-label-grid mt-4 text-center">
                    <div class="rounded-full bg-rose-50 px-2 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-rose-600">
                        Problem
                    </div>
                    <div class="rounded-full bg-orange-50 px-2 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-orange-600">
                        Solution
                    </div>
                    <div class="rounded-full bg-amber-50 px-2 py-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-amber-700">
                        Business Model
                    </div>
                </div>

                <div class="spr-summary-grid mt-4 text-center">
                    <div class="rounded-2xl border border-slate-200 bg-white/90 px-3 py-3">
                        <div class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">Problem</div>
                        <div class="mt-2 text-sm font-semibold leading-5 text-slate-700" x-text="result ? result.problem.label : 'Waiting for a bad idea'"></div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white/90 px-3 py-3">
                        <div class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">Solution</div>
                        <div class="mt-2 text-sm font-semibold leading-5 text-slate-700" x-text="result ? result.solution.label : 'VC nonsense queued'"></div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white/90 px-3 py-3">
                        <div class="text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-400">Model</div>
                        <div class="mt-2 text-sm font-semibold leading-5 text-slate-700" x-text="result ? result.model.label : 'Revenue fiction pending'"></div>
                    </div>
                </div>

                <div class="mt-4 rounded-3xl border border-slate-200 bg-white/90 p-4 shadow-sm">
                    <template x-if="result">
                        <div class="space-y-3">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                <div>
                                    <div class="text-xs font-semibold uppercase tracking-[0.2em] text-orange-500">Pitch Ready</div>
                                    <div class="mt-1 text-sm leading-6 text-slate-600">Your generated pitch, valuation, and LinkedIn copy are highlighted in the next section below.</div>
                                </div>
                                <button
                                    type="button"
                                    @click="scrollToResults()"
                                    class="rounded-2xl bg-orange-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-orange-600"
                                >
                                    Jump to result
                                </button>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                                <span class="rounded-full bg-slate-100 px-3 py-1 font-medium">Seed <span class="font-mono text-slate-700" x-text="seed"></span></span>
                                <span class="rounded-full bg-orange-50 px-3 py-1 font-medium text-orange-700">Result section highlighted below</span>
                            </div>
                        </div>
                    </template>

                    <template x-if="!result">
                        <div class="space-y-2 text-sm text-slate-600">
                            <div class="font-semibold text-slate-900">What appears next</div>
                            <div>After each spin you get a one-line pitch, fake valuation, investor quote, shareable URL, and LinkedIn post in the next section down.</div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>

    <template x-if="!result">
        <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-10 text-center text-sm leading-6 text-slate-500">
            Spin the wheel to generate a workplace startup nobody asked for, then copy the pitch straight into your imaginary launch post.
        </div>
    </template>

    <template x-if="result">
        <div x-ref="results" class="space-y-6">
            <div class="spr-results-glow rounded-3xl border border-orange-200 bg-gradient-to-r from-orange-50 via-amber-50 to-white px-5 py-4">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="text-xs font-semibold uppercase tracking-[0.22em] text-orange-600">Your Generated Pitch</div>
                        <div class="mt-1 text-sm leading-6 text-slate-600">This is the latest spin. Copy what you need, share it, or jump back up and spin again.</div>
                    </div>
                    <button
                        type="button"
                        @click="spin()"
                        class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
                    >
                        Spin another
                    </button>
                </div>
            </div>

            <div class="spr-results-primary">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">One-sentence pitch</div>
                            <h3 class="mt-2 text-2xl font-black tracking-tight text-slate-900" x-text="result.companyName"></h3>
                        </div>
                        <button
                            type="button"
                            @click="copyText(result.pitch, 'pitch')"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                            x-text="copied.pitch ? 'Copied!' : 'Copy pitch'"
                        ></button>
                    </div>

                    <p class="mt-4 text-lg leading-8 text-slate-800 spr-copy-area" x-text="result.pitch"></p>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700" x-text="result.problem.label"></span>
                        <span class="rounded-full bg-orange-50 px-3 py-1 text-xs font-semibold text-orange-700" x-text="result.solution.label"></span>
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700" x-text="result.model.label"></span>
                    </div>
                </div>

                <div class="grid gap-4">
                    <div class="rounded-3xl border border-slate-200 bg-slate-900 p-5 text-white shadow-sm">
                        <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Fake valuation</div>
                        <div class="mt-3 text-3xl font-black tracking-tight" x-text="result.valuation"></div>
                        <div class="mt-2 text-sm leading-6 text-slate-300" x-text="result.valuationCaption"></div>
                    </div>

                    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Investor quote</div>
                        <blockquote class="mt-3 text-base leading-7 text-slate-800">
                            "<span x-text="result.investorQuote"></span>"
                        </blockquote>
                        <div class="mt-3 text-sm font-semibold text-slate-600" x-text="result.investorSignature"></div>
                    </div>
                </div>
            </div>

            <div class="spr-results-secondary">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">LinkedIn launch copy</div>
                            <p class="mt-2 text-sm leading-6 text-slate-500">Built to look sincere enough that someone will ask for the deck.</p>
                        </div>
                        <button
                            type="button"
                            @click="copyText(result.linkedinCopy, 'linkedin')"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                            x-text="copied.linkedin ? 'Copied!' : 'Copy LinkedIn post'"
                        ></button>
                    </div>

                    <div class="mt-4 rounded-2xl bg-slate-50 p-4 text-sm leading-7 text-slate-800 spr-copy-area" x-text="result.linkedinCopy"></div>
                </div>

                <div class="grid gap-4">
                    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Share this disaster</div>
                                <p class="mt-2 break-all text-sm leading-6 text-slate-600" x-text="shareUrl"></p>
                            </div>
                            <button
                                type="button"
                                @click="copyText(shareUrl, 'url')"
                                class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                                x-text="copied.url ? 'Copied!' : 'Copy URL'"
                            ></button>
                        </div>
                    </div>

                    <template x-if="pollEnabled">
                        <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-400">Would you fund this?</div>
                            <div class="mt-4 space-y-3">
                                <template x-for="option in result.pollOptions" :key="option.label">
                                    <div class="rounded-2xl bg-slate-50 p-3">
                                        <div class="flex items-center justify-between gap-3 text-sm font-semibold text-slate-700">
                                            <span x-text="option.label"></span>
                                            <span x-text="option.percent + '%'"></span>
                                        </div>
                                        <div class="mt-2 h-2 rounded-full bg-slate-200">
                                            <div class="h-2 rounded-full bg-slate-900" :style="`width:${option.percent}%`"></div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>

    <div
        x-show="showResultHint && result"
        x-transition.opacity.duration.300ms
        class="fixed inset-x-4 bottom-4 z-40 xl:hidden"
        x-cloak
    >
        <button
            type="button"
            @click="scrollToResults()"
            class="spr-results-glow flex w-full items-center justify-between rounded-2xl border border-orange-200 bg-white px-4 py-3 text-left shadow-lg"
        >
            <div>
                <div class="text-xs font-semibold uppercase tracking-[0.18em] text-orange-600">Pitch Ready Below</div>
                <div class="mt-1 text-sm font-medium text-slate-800">Jump straight to the generated result</div>
            </div>
            <div class="spr-float text-orange-500">
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m0 0l-6-6m6 6l6-6"/>
                </svg>
            </div>
        </button>
    </div>
</div>

@push('scripts')
<script>
function startupPitchRoulette() {
    const MODE_OPTIONS = [
        { id: 'seed-round', label: 'Seed Round', kicker: 'Plausible enough', hint: 'Still bad, but a founder could post it with a straight face.' },
        { id: 'series-a', label: 'Series A', kicker: 'Stretching reality', hint: 'Someone with a fund probably called this category-defining.' },
        { id: 'unicorn', label: 'Unicorn', kicker: 'Completely unhinged', hint: 'Not a company. A movement. Possibly a doctrine.' },
    ];

    const PROBLEMS = [
        { label: 'recruiters who ghost candidates', pain: 'candidate silence debt', audience: 'talent teams' },
        { label: 'interview panels that never leave feedback', pain: 'scorecard paralysis', audience: 'hiring managers' },
        { label: 'back-to-back meetings that should have been emails', pain: 'calendar fatigue', audience: 'knowledge workers' },
        { label: 'onboarding that feels like a scavenger hunt', pain: 'new-hire confusion', audience: 'people ops teams' },
        { label: 'performance reviews nobody believes', pain: 'quarterly theatre', audience: 'HR leaders' },
        { label: 'job descriptions written like ransom notes', pain: 'hiring funnel drop-off', audience: 'recruitment teams' },
        { label: 'CV screening that rewards keyword cosplay', pain: 'resume roulette', audience: 'recruiters' },
        { label: 'candidate databases turning into digital graveyards', pain: 'pipeline entropy', audience: 'agency teams' },
        { label: 'standups that become group therapy with no resolution', pain: 'ritualised time loss', audience: 'engineering managers' },
        { label: 'notice periods that kill momentum', pain: 'placement drag', audience: 'staffing firms' },
        { label: 'employee engagement surveys nobody reads', pain: 'feedback landfill', audience: 'People teams' },
        { label: 'ATS workflows that require a support group', pain: 'workflow resentment', audience: 'operations leads' },
    ];

    const SOLUTIONS = [
        { label: 'an AI-powered blockchain', detail: 'turns every awkward workplace moment into a trusted data primitive' },
        { label: 'a browser extension with agent swarms', detail: 'deploys auto-coaches inside every tab your team opens' },
        { label: 'a decentralised talent operating system', detail: 'reimagines admin as a market nobody asked to join' },
        { label: 'wearable analytics for career velocity', detail: 'quantifies office vibes before your pulse settles' },
        { label: 'a vertical SaaS workflow cloud', detail: 'connects every stakeholder to a dashboard with too many tabs' },
        { label: 'an ambient compliance co-pilot', detail: 'nudges teams until governance becomes a personality trait' },
        { label: 'a GPT-native meeting substrate', detail: 'summarises intent, politics, and passive aggression in real time' },
        { label: 'a network-state people platform', detail: 'treats every employer as a programmable community' },
        { label: 'a crypto-backed accountability layer', detail: 'tokenises follow-up so nobody can claim they missed the email' },
        { label: 'a sentiment graph for modern work', detail: 'maps morale drift before anyone updates their CV' },
        { label: 'a no-code orchestration cockpit', detail: 'lets operators drag-and-drop their way into a new management religion' },
        { label: 'an embedded founder-mode coprocessor', detail: 'brings venture-backed intensity to every everyday process' },
    ];

    const MODELS = [
        { label: 'subscription-based NFTs', detail: 'recurring ownership theatre for recurring pain' },
        { label: 'usage-based enterprise SaaS', detail: 'charging more each time the org gets messier' },
        { label: 'API credits for culture transformation', detail: 'metered access to spiritual alignment' },
        { label: 'a premium community tier', detail: 'because the product alone cannot justify the round' },
        { label: 'token-gated seat licences', detail: 'SaaS pricing, but with extra confusion' },
        { label: 'B2B2C founder memberships', detail: 'selling status as if it were infrastructure' },
        { label: 'white-label licensing for consultants', detail: 'letting agencies repackage the chaos' },
        { label: 'an enterprise freemium moat', detail: 'free until procurement accidentally signs the annual plan' },
        { label: 'sponsorship-backed dashboards', detail: 'ad-tech for internal dysfunction' },
        { label: 'marketplace take rates on workplace rituals', detail: 'monetising every workflow that should have stayed small' },
        { label: 'outcome-based pricing indexed to vibes', detail: 'finops for morale fiction' },
        { label: 'franchise rights for operators', detail: 'standardising nonsense at scale' },
    ];

    const NAME_PREFIXES = ['Ghost', 'Loop', 'Hire', 'Pitch', 'Signal', 'Talent', 'Sync', 'Orbit', 'Panel', 'Culture', 'Proof', 'Nimbus', 'Metric', 'Proxy', 'Roster', 'Pulse'];
    const NAME_SUFFIXES = ['Forge', 'Flow', 'Chain', 'Grid', 'Mint', 'Pilot', 'Layer', 'Beacon', 'Drive', 'Sprint', 'Stack', 'Foundry', 'Bridge', 'Wave', 'Pad', 'Engine'];
    const TAGLINES = {
        'seed-round': [
            'Mildly alarming. Weirdly fundable.',
            'Yes, somebody would post this unironically.',
            'Deck almost writes itself.',
        ],
        'series-a': [
            'This somehow already has advisors.',
            'Someone has definitely called this category-defining.',
            'The second slide says operating system.',
        ],
        'unicorn': [
            'We are not a company. We are a movement.',
            'The cap table is now a belief system.',
            'No moat, only destiny.',
        ],
    };

    const INVESTOR_QUOTES = {
        'seed-round': [
            'This is the future of work, and I say that as someone who has never had a job.',
            'It feels inevitable in the way all slightly cursed marketplaces do.',
            'The TAM is enormous if you define the market loosely enough.',
            'I opened the deck as a joke and accidentally wired the pre-seed.',
        ],
        'series-a': [
            'This is the control plane for organisational trust, or at least that is what the memo says.',
            'We backed the team because they used the words platform, layer, and velocity in one sentence.',
            'Every broken workflow becomes a market once the story is expensive enough.',
            'This is what happens when enterprise software learns to pitch itself.',
        ],
        'unicorn': [
            'We are not investing in software. We are investing in a new human operating system.',
            'At this stage valuation is less about revenue and more about narrative liquidity.',
            'The product is optional. The movement is compounding.',
            'This founder has transcended category and possibly accountability.',
        ],
    };

    const INVESTOR_FIRMS = [
        'Velocity Beige Ventures',
        'Calendar Crisis Capital',
        'North Star Maybe Fund',
        'Frictionless Narrative Partners',
        'Human Middleware Ventures',
        'Conviction Theatre Capital',
        'Workflow Mirage Fund',
        'Parallel Universe Ventures',
    ];

    function seededRng(seed) {
        let h = 2166136261;
        for (let i = 0; i < seed.length; i++) {
            h ^= seed.charCodeAt(i);
            h = Math.imul(h, 16777619);
        }

        return function () {
            h += h << 13;
            h ^= h >>> 7;
            h += h << 3;
            h ^= h >>> 17;
            h += h << 5;
            return ((h >>> 0) / 4294967296);
        };
    }

    function generateSeed() {
        const chars = 'abcdefghijklmnopqrstuvwxyz0123456789';
        const bytes = window.crypto && window.crypto.getRandomValues ? window.crypto.getRandomValues(new Uint8Array(10)) : null;
        let out = '';

        for (let i = 0; i < 10; i++) {
            const value = bytes ? bytes[i] : Math.floor(Math.random() * 256);
            out += chars[value % chars.length];
        }

        return out;
    }

    function pick(list, rng) {
        return list[Math.floor(rng() * list.length)];
    }

    function currency(amount, suffix) {
        if (suffix === 'B') {
            return '$' + amount.toFixed(1) + 'B';
        }

        if (Number.isInteger(amount)) {
            return '$' + amount + 'M';
        }

        return '$' + amount.toFixed(1) + 'M';
    }

    function buildValuation(mode, rng) {
        if (mode === 'seed-round') {
            const amount = Math.round((2 + rng() * 16) * 10) / 10;
            return {
                value: currency(amount, 'M'),
                caption: 'pre-seed valuation sustained entirely by deck aesthetics',
            };
        }

        if (mode === 'series-a') {
            const amount = Math.round((28 + rng() * 210) * 10) / 10;
            return {
                value: currency(amount, 'M'),
                caption: 'post-money valuation justified by one aggressive cohort chart',
            };
        }

        const amount = Math.round((1.2 + rng() * 8.4) * 10) / 10;
        return {
            value: currency(amount, 'B'),
            caption: 'fully diluted narrative valuation with no respect for earthly constraints',
        };
    }

    function capitalise(value) {
        return value.charAt(0).toUpperCase() + value.slice(1);
    }

    function buildCompanyName(rng) {
        const first = pick(NAME_PREFIXES, rng);
        let second = pick(NAME_SUFFIXES, rng);

        if (first === second) {
            second = 'Stack';
        }

        return first + second;
    }

    function buildPitch(mode, companyName, problem, solution, model, tagline) {
        if (mode === 'seed-round') {
            return companyName + ' is ' + solution.label + ' for ' + problem.label + ', helping ' + problem.audience + ' turn ' + problem.pain + ' into a cleaner workflow through ' + model.label + '; ' + tagline;
        }

        if (mode === 'series-a') {
            return companyName + ' is the all-in-one category layer for ' + problem.label + ', using ' + solution.label + ' to convert ' + problem.pain + ' into strategic leverage and capture value through ' + model.label + '; ' + tagline;
        }

        return companyName + ' is not a startup but a movement for ' + problem.label + ', combining ' + solution.label + ' with ' + model.label + ' to replatform ' + capitalise(problem.audience) + ' into a network-state growth engine; ' + tagline;
    }

    function buildLinkedInCopy(result, pollEnabled) {
        const lines = [
            'Today we are officially introducing ' + result.companyName + '.',
            '',
            result.pitch,
            '',
            'We built this because ' + result.problem.label + ' keeps creating ' + result.problem.pain + ', and the old playbooks are not designed for modern teams.',
            'Our wedge is ' + result.solution.detail + ', while our revenue engine is ' + result.model.detail + '.',
            '',
            'Current status: ' + result.valuation + '.',
            '"' + result.investorQuote + '" - ' + result.investorSignature,
        ];

        if (pollEnabled) {
            lines.push('', 'Would you fund this?', 'Poll: Yes, absolutely | No, but I respect the audacity');
        }

        lines.push('', '#futureofwork #hiring #startups #saas');

        return lines.join("\n");
    }

    function buildPoll(seed) {
        const rng = seededRng(seed + ':poll');
        const yes = 18 + Math.floor(rng() * 63);
        const no = 100 - yes;

        return [
            { label: 'Yes, fund it immediately', percent: yes },
            { label: 'No, but send the deck anyway', percent: no },
        ];
    }

    return {
        modeOptions: MODE_OPTIONS,
        mode: 'seed-round',
        seed: '',
        result: null,
        spinning: false,
        pollEnabled: true,
        wheelRotation: 0,
        showResultHint: false,
        copied: {
            pitch: false,
            linkedin: false,
            url: false,
        },

        get currentMode() {
            return this.modeOptions.find((option) => option.id === this.mode) || this.modeOptions[0];
        },

        get shareUrl() {
            const url = new URL(window.location.href);
            url.searchParams.set('mode', this.mode);
            url.searchParams.set('poll', this.pollEnabled ? '1' : '0');

            if (this.seed) {
                url.searchParams.set('seed', this.seed);
            } else {
                url.searchParams.delete('seed');
            }

            return url.toString();
        },

        init() {
            const params = new URLSearchParams(window.location.search);
            const mode = params.get('mode');
            const poll = params.get('poll');
            const seed = params.get('seed');

            if (this.modeOptions.some((option) => option.id === mode)) {
                this.mode = mode;
            }

            if (poll === '0') {
                this.pollEnabled = false;
            }

            if (seed) {
                this.seed = seed;
                this.result = this.buildResult(seed, this.mode);
                this.showResultHint = true;
                this.updateUrl();
            }
        },

        setMode(mode) {
            this.mode = mode;

            if (this.seed) {
                this.result = this.buildResult(this.seed, this.mode);
            }

            this.updateUrl();
        },

        handlePollToggle() {
            if (this.seed) {
                this.result = this.buildResult(this.seed, this.mode);
            }

            this.updateUrl();
        },

        spin() {
            if (this.spinning) {
                return;
            }

            this.spinning = true;
            this.showResultHint = false;
            this.seed = generateSeed();

            const rng = seededRng(this.seed + ':wheel');
            this.wheelRotation += 1620 + Math.floor(rng() * 420);
            this.updateUrl();

            window.setTimeout(() => {
                this.result = this.buildResult(this.seed, this.mode);
                this.spinning = false;
                this.showResultHint = true;

                if (window.innerWidth < 1280) {
                    window.setTimeout(() => this.scrollToResults(false), 180);
                }
            }, 1380);
        },

        buildResult(seed, mode) {
            const rng = seededRng(seed + ':' + mode);
            const companyName = buildCompanyName(rng);
            const problem = pick(PROBLEMS, rng);
            const solution = pick(SOLUTIONS, rng);
            const model = pick(MODELS, rng);
            const tagline = pick(TAGLINES[mode], rng);
            const valuation = buildValuation(mode, rng);
            const investorQuote = pick(INVESTOR_QUOTES[mode], rng);
            const investorSignature = 'Partner, ' + pick(INVESTOR_FIRMS, rng);
            const pitch = buildPitch(mode, companyName, problem, solution, model, tagline);
            const pollOptions = buildPoll(seed + ':' + mode);

            return {
                companyName,
                pitch,
                problem,
                solution,
                model,
                valuation: valuation.value,
                valuationCaption: valuation.caption,
                investorQuote,
                investorSignature,
                pollOptions,
                linkedinCopy: buildLinkedInCopy({
                    companyName,
                    pitch,
                    problem,
                    solution,
                    model,
                    valuation: valuation.value,
                    investorQuote,
                    investorSignature,
                }, this.pollEnabled),
            };
        },

        updateUrl() {
            const url = new URL(window.location.href);
            url.searchParams.set('mode', this.mode);
            url.searchParams.set('poll', this.pollEnabled ? '1' : '0');

            if (this.seed) {
                url.searchParams.set('seed', this.seed);
            } else {
                url.searchParams.delete('seed');
            }

            window.history.replaceState({}, '', url.toString());
        },

        scrollToResults(hideHint = true) {
            if (!this.$refs.results) {
                return;
            }

            this.$refs.results.scrollIntoView({
                behavior: 'smooth',
                block: 'start',
            });

            if (hideHint) {
                this.showResultHint = false;
            }
        },

        copyText(text, key) {
            navigator.clipboard.writeText(text).then(() => {
                this.copied[key] = true;
                window.setTimeout(() => {
                    this.copied[key] = false;
                }, 2000);
            });
        },
    };
}
</script>
@endpush
