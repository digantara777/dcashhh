import { Head, useForm } from '@inertiajs/react';
import DashboardLayout from '@/Layouts/DashboardLayout';

export default function OnboardingIndex({ tenant }) {
    const { post, processing } = useForm({ data: {} });

    const advance = () => {
        post(route('onboarding.step', { step: Math.min((tenant.onboarding_step || 1) + 1, 7) }));
    };

    const steps = ['Account', 'Business', 'Outlet', 'Products', 'Staff', 'Subscription', 'Finish'];

    return (
        <DashboardLayout>
            <Head title="Business onboarding" />
            <div className="mx-auto max-w-4xl space-y-6 p-6">
                <div>
                    <p className="text-sm font-medium text-primary-600">Welcome to {tenant.name}</p>
                    <h1 className="mt-1 text-2xl font-bold text-slate-900 dark:text-white">Set up your business</h1>
                </div>

                <div className="grid gap-3 sm:grid-cols-7">
                    {steps.map((label, index) => {
                        const step = index + 1;
                        const active = step === tenant.onboarding_step;
                        const complete = step < tenant.onboarding_step;
                        return (
                            <div key={label} className={`rounded-xl border p-3 text-center text-xs ${active ? 'border-primary-500 bg-primary-50 text-primary-700' : complete ? 'border-emerald-300 bg-emerald-50 text-emerald-700' : 'border-slate-200 text-slate-500'}`}>
                                {step}. {label}
                            </div>
                        );
                    })}
                </div>

                <div className="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <h2 className="text-lg font-semibold">Continue setup</h2>
                    <p className="mt-2 text-sm text-slate-600 dark:text-slate-400">
                        Your onboarding progress is saved by tenant. Complete your business profile, first outlet, products, staff invitations, and subscription.
                    </p>
                    <button type="button" onClick={advance} disabled={processing} className="mt-5 rounded-xl bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                        Save and continue
                    </button>
                </div>
            </div>
        </DashboardLayout>
    );
}
