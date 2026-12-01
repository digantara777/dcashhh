import { Head } from '@inertiajs/react';
import DashboardLayout from '@/Layouts/DashboardLayout';

const cards = [
    ['Tenants', 'tenants'], ['Active tenants', 'active_tenants'], ['Users', 'users'],
    ['Subscriptions', 'subscriptions'], ['Pending invoices', 'pending_invoices'], ['Plans', 'plans'],
];

export default function PlatformAdminOverview({ metrics, recentTenants = [], recentInvoices = [] }) {
    return (
        <DashboardLayout>
            <Head title="Platform Admin" />
            <div className="mx-auto max-w-7xl space-y-6 p-6">
                <header><h1 className="text-2xl font-bold text-slate-900 dark:text-white">Platform overview</h1><p className="mt-1 text-sm text-slate-500">Read-only SaaS operations dashboard.</p></header>
                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">{cards.map(([label, key]) => <div key={key} className="rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"><p className="text-sm text-slate-500">{label}</p><p className="mt-2 text-3xl font-bold">{metrics[key] ?? 0}</p></div>)}</div>
                <section className="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900"><h2 className="font-semibold">Recent tenants</h2><div className="mt-3 overflow-x-auto"><table className="w-full text-left text-sm"><thead><tr className="border-b"><th className="py-2">Business</th><th>Slug</th><th>Status</th><th>Created</th></tr></thead><tbody>{recentTenants.map((tenant) => <tr key={tenant.id} className="border-b last:border-0"><td className="py-3">{tenant.name}</td><td>{tenant.slug}</td><td>{tenant.status}</td><td>{new Date(tenant.created_at).toLocaleDateString('id-ID')}</td></tr>)}</tbody></table></div></section>
                <section className="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-800 dark:bg-slate-900"><h2 className="font-semibold">Recent invoices</h2><div className="mt-3 space-y-2">{recentInvoices.map((invoice) => <div key={invoice.id} className="flex justify-between gap-4 border-b py-2 text-sm last:border-0"><span>{invoice.number} · {invoice.tenant?.name || 'Tenant'}</span><span className="capitalize">{invoice.status}</span></div>)}{!recentInvoices.length && <p className="text-sm text-slate-500">No invoices yet.</p>}</div></section>
            </div>
        </DashboardLayout>
    );
}
