import { Head, useForm } from '@inertiajs/react';
import DashboardLayout from '@/Layouts/DashboardLayout';

const money = (amount, currency = 'IDR') => new Intl.NumberFormat('id-ID', { style: 'currency', currency, maximumFractionDigits: 0 }).format(amount || 0);

export default function BillingIndex({ subscription, invoices = [], usage = {}, status }) {
    const { data, setData, post, processing } = useForm({ billing_interval: 'monthly' });

    return (
        <DashboardLayout>
            <Head title="Billing" />
            <div className="mx-auto max-w-6xl space-y-6 p-6">
                <header>
                    <h1 className="text-2xl font-bold text-slate-900 dark:text-white">Subscription & Billing</h1>
                    <p className="mt-1 text-sm text-slate-500">Manage your plan and review invoices.</p>
                </header>
                {status && <div role="status" className="rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{status}</div>}
                <section className="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <h2 className="text-lg font-semibold">Current plan</h2>
                    {subscription ? <>
                        <p className="mt-2 text-xl font-bold">{subscription.plan?.name || 'Plan'}</p>
                        <p className="text-sm text-slate-500">Status: {subscription.status}{subscription.trial_ends_at ? ` · Trial until ${new Date(subscription.trial_ends_at).toLocaleDateString('id-ID')}` : ''}</p>
                        <form onSubmit={(event) => { event.preventDefault(); post(route('billing.invoices.store')); }} className="mt-4 flex flex-wrap items-center gap-3">
                            <select aria-label="Billing interval" value={data.billing_interval} onChange={(event) => setData('billing_interval', event.target.value)} className="rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800">
                                <option value="monthly">Monthly · {money(subscription.plan?.monthly_price, 'IDR')}</option>
                                <option value="annual">Annual · {money(subscription.plan?.annual_price, 'IDR')}</option>
                            </select>
                            <button disabled={processing} className="rounded-lg bg-primary-600 px-4 py-2 text-sm font-semibold text-white disabled:opacity-60">Create invoice</button>
                        </form>
                    </> : <p className="mt-2 text-sm text-slate-500">No subscription found. Contact support to activate a plan.</p>}
                </section>
                <section className="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <h2 className="text-lg font-semibold">Usage</h2>
                    <div className="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        {Object.entries(usage).map(([name, value]) => <div key={name} className="rounded-xl bg-slate-50 p-4 dark:bg-slate-800"><p className="text-sm capitalize text-slate-500">{name}</p><p className="mt-1 font-semibold">{value.used} / {value.limit ?? 'Unlimited'}</p></div>)}
                    </div>
                </section>
                <section className="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900">
                    <h2 className="text-lg font-semibold">Invoices</h2>
                    <div className="mt-4 overflow-x-auto"><table className="w-full text-left text-sm"><thead><tr className="border-b"><th className="py-2">Number</th><th>Period</th><th>Status</th><th className="text-right">Total</th></tr></thead><tbody>
                        {invoices.map((invoice) => <tr key={invoice.id} className="border-b last:border-0"><td className="py-3">{invoice.number}</td><td>{invoice.billing_interval}</td><td className="capitalize">{invoice.status}</td><td className="text-right">{money(invoice.total, invoice.currency)}</td></tr>)}
                        {!invoices.length && <tr><td colSpan="4" className="py-5 text-center text-slate-500">No invoices yet.</td></tr>}
                    </tbody></table></div>
                </section>
            </div>
        </DashboardLayout>
    );
}
