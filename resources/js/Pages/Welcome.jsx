import { Link } from "@inertiajs/react";
import { useTranslation } from "react-i18next";
import PublicLayout from "@/Layouts/PublicLayout";
import PublicSeo from "@/Components/Public/PublicSeo";
import { BrandLogo } from "@/Components/Brand/Logo";
import {
    IconShoppingCart,
    IconWallet,
    IconBuildingWarehouse,
    IconReceiptTax,
    IconChartBar,
    IconReportMoney,
    IconUsers,
    IconBrandWhatsapp,
    IconShieldLock,
    IconCloudOff,
    IconBrandGithub,
    IconStar,
    IconArrowRight,
    IconDeviceMobile,
    IconQrcode,
    IconApi,
    IconCircleCheck,
} from "@tabler/icons-react";

const GITHUB_URL = "https://github.com/aryadwiputra/point-of-sales";

const stats = [
    { value: "200+", labelKey: "stats.stars" },
    { value: "44+", labelKey: "stats.features" },
    { value: "AGPL-3.0", labelKey: "stats.license" },
    { value: "8", labelKey: "stats.modules" },
];

const features = [
    { icon: IconShoppingCart, key: "pos" },
    { icon: IconWallet, key: "payment" },
    { icon: IconBuildingWarehouse, key: "warehouse" },
    { icon: IconReceiptTax, key: "tax" },
    { icon: IconChartBar, key: "reports" },
    { icon: IconReportMoney, key: "receivables" },
    { icon: IconUsers, key: "crm" },
    { icon: IconBrandWhatsapp, key: "whatsapp" },
    { icon: IconShieldLock, key: "rbac" },
    { icon: IconCloudOff, key: "offline" },
    { icon: IconQrcode, key: "dinein" },
    { icon: IconApi, key: "api" },
];

export default function Welcome() {
    const { t } = useTranslation("landing");

    return (
        <PublicLayout>
            <PublicSeo titleKey="meta.title" descriptionKey="meta.description" path="/" />

            <section className="relative overflow-hidden px-6 pb-20 pt-16 sm:pt-24 lg:pb-28">
                <div aria-hidden="true" className="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[620px] bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-primary-100/80 via-slate-50 to-slate-50 dark:from-primary-950/60 dark:via-slate-950 dark:to-slate-950" />
                <div className="mx-auto max-w-7xl">
                    <div className="mx-auto max-w-4xl text-center">
                        <div className="mb-8 flex justify-center"><BrandLogo height={48} /></div>
                        <div className="inline-flex items-center gap-2 rounded-full border border-primary-200 bg-white/80 px-4 py-2 text-sm font-medium text-primary-700 shadow-sm dark:border-primary-900 dark:bg-slate-900/80 dark:text-primary-300">
                            <span className="h-2 w-2 rounded-full bg-emerald-500" />
                            {t("hero.badge")}
                        </div>
                        <h1 className="mt-7 text-4xl font-black leading-[1.08] tracking-tight text-slate-950 dark:text-white sm:text-6xl lg:text-7xl">
                            {t("hero.title")}
                            <span className="mt-2 block bg-gradient-to-r from-primary-500 to-indigo-500 bg-clip-text text-transparent">{t("hero.titleAccent")}</span>
                        </h1>
                        <p className="mx-auto mt-6 max-w-2xl text-lg leading-8 text-slate-600 dark:text-slate-300 sm:text-xl">
                            {t("hero.desc")}
                        </p>
                        <div className="mt-9 flex flex-col justify-center gap-3 sm:flex-row">
                            <Link href="/login" className="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-600 px-6 py-3.5 font-semibold text-white shadow-lg shadow-primary-600/20 transition hover:-translate-y-0.5 hover:bg-primary-700">
                                <IconDeviceMobile size={19} />{t("hero.ctaDemo")}<IconArrowRight size={18} />
                            </Link>
                            <a href={GITHUB_URL} target="_blank" rel="noopener noreferrer" className="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-6 py-3.5 font-semibold text-slate-700 transition hover:border-slate-300 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800">
                                <IconBrandGithub size={19} />{t("hero.ctaStar")}<IconStar size={16} className="text-amber-400" />
                            </a>
                        </div>
                        <div className="mt-5 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-sm text-slate-500 dark:text-slate-400">
                            <span className="inline-flex items-center gap-1.5"><IconCircleCheck size={16} className="text-emerald-500" />Open source</span>
                            <span className="inline-flex items-center gap-1.5"><IconCircleCheck size={16} className="text-emerald-500" />Siap untuk multi-outlet</span>
                            <span className="inline-flex items-center gap-1.5"><IconCircleCheck size={16} className="text-emerald-500" />Bisa digunakan offline</span>
                        </div>
                    </div>

                    <div className="relative mx-auto mt-16 max-w-6xl">
                        <div aria-hidden="true" className="absolute -inset-4 rounded-[2rem] bg-gradient-to-r from-primary-500/20 via-indigo-500/10 to-cyan-500/20 blur-2xl" />
                        <div className="relative overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-2xl shadow-slate-900/10 dark:border-slate-700 dark:bg-slate-900">
                            <div className="flex items-center gap-3 border-b border-slate-200 px-4 py-3 dark:border-slate-700">
                                <div className="flex gap-1.5"><span className="h-2.5 w-2.5 rounded-full bg-rose-400" /><span className="h-2.5 w-2.5 rounded-full bg-amber-400" /><span className="h-2.5 w-2.5 rounded-full bg-emerald-400" /></div>
                                <div className="mx-auto rounded-md bg-slate-100 px-20 py-1 text-xs text-slate-500 dark:bg-slate-800">app.dikasir.id</div>
                            </div>
                            <img src="/media/revamp-pos.png" alt="Tampilan dashboard Dikasir" className="block w-full" fetchPriority="high" />
                        </div>
                    </div>
                </div>
            </section>

            <section className="border-y border-slate-200 bg-white px-6 py-10 dark:border-slate-800 dark:bg-slate-900/60">
                <div className="mx-auto grid max-w-5xl grid-cols-2 gap-8 md:grid-cols-4">
                    {stats.map((stat) => (
                        <div key={stat.labelKey} className="text-center">
                            <p className="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{stat.value}</p>
                            <p className="mt-1 text-sm text-slate-500 dark:text-slate-400">{t(stat.labelKey)}</p>
                        </div>
                    ))}
                </div>
            </section>

            <section id="fitur" className="px-6 py-20 sm:py-28">
                <div className="mx-auto max-w-7xl">
                    <div className="mx-auto mb-14 max-w-2xl text-center">
                        <span className="text-sm font-bold uppercase tracking-[0.18em] text-primary-600 dark:text-primary-400">Satu platform, semua operasional</span>
                        <h2 className="mt-4 text-3xl font-extrabold tracking-tight text-slate-950 dark:text-white sm:text-5xl">{t("features.title")}</h2>
                        <p className="mt-5 text-lg leading-8 text-slate-600 dark:text-slate-400">{t("features.desc")}</p>
                    </div>
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {features.map(({ icon: Icon, key }, index) => (
                            <article key={key} className="group rounded-2xl border border-slate-200 bg-white p-6 transition hover:-translate-y-1 hover:border-primary-200 hover:shadow-xl hover:shadow-primary-900/5 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-primary-800">
                                <div className={`mb-5 flex h-11 w-11 items-center justify-center rounded-xl ${index % 3 === 0 ? "bg-primary-50 text-primary-600 dark:bg-primary-950/60 dark:text-primary-400" : index % 3 === 1 ? "bg-indigo-50 text-indigo-600 dark:bg-indigo-950/60 dark:text-indigo-400" : "bg-cyan-50 text-cyan-600 dark:bg-cyan-950/60 dark:text-cyan-400"}`}>
                                    <Icon size={23} stroke={1.8} />
                                </div>
                                <h3 className="text-lg font-bold text-slate-900 dark:text-white">{t(`features.${key}.title`)}</h3>
                                <p className="mt-2 text-sm leading-6 text-slate-600 dark:text-slate-400">{t(`features.${key}.desc`)}</p>
                            </article>
                        ))}
                    </div>
                    <div className="mt-10 text-center">
                        <Link href="/fitur" className="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:border-primary-300 hover:text-primary-700 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:border-primary-700 dark:hover:text-primary-300">
                            {t("features.cta")}<IconArrowRight size={17} />
                        </Link>
                    </div>
                </div>
            </section>

            <section id="screenshot" className="border-y border-slate-200 bg-white px-6 py-20 dark:border-slate-800 dark:bg-slate-900/50 sm:py-24">
                <div className="mx-auto grid max-w-6xl items-center gap-12 lg:grid-cols-2">
                    <div>
                        <span className="text-sm font-bold uppercase tracking-[0.18em] text-primary-600 dark:text-primary-400">Dirancang untuk bisnis yang berkembang</span>
                        <h2 className="mt-4 text-3xl font-extrabold tracking-tight text-slate-950 dark:text-white sm:text-4xl">{t("workflow.title")}</h2>
                        <p className="mt-5 text-lg leading-8 text-slate-600 dark:text-slate-400">{t("workflow.desc")}</p>
                        <div className="mt-8 space-y-4">
                            {["pos", "warehouse", "reports"].map((key) => (
                                <div key={key} className="flex items-start gap-3">
                                    <IconCircleCheck size={21} className="mt-0.5 shrink-0 text-emerald-500" />
                                    <p className="text-sm leading-6 text-slate-600 dark:text-slate-300">{t(`features.${key}.desc`)}</p>
                                </div>
                            ))}
                        </div>
                        <Link href="/dokumentasi" className="mt-8 inline-flex items-center gap-2 font-semibold text-primary-600 hover:text-primary-700 dark:text-primary-400">
                            {t("workflow.detailDocs")}<IconArrowRight size={18} />
                        </Link>
                    </div>
                    <div className="grid grid-cols-2 gap-3">
                        {["/screenshots/02-pos-checkout.png", "/screenshots/06-stock-opnames.png", "/screenshots/12-receivables.png", "/screenshots/15-sales-report.png"].map((src, index) => (
                            <div key={src} className={`overflow-hidden rounded-xl border border-slate-200 bg-slate-100 shadow-lg dark:border-slate-700 dark:bg-slate-800 ${index === 0 || index === 3 ? "translate-y-5" : ""}`}>
                                <img src={src} alt="Pratinjau fitur Dikasir" loading="lazy" className="h-full min-h-36 w-full object-cover object-top transition duration-500 hover:scale-105" />
                            </div>
                        ))}
                    </div>
                </div>
            </section>

            <section id="instalasi" className="px-6 py-20 sm:py-24">
                <div className="mx-auto max-w-5xl overflow-hidden rounded-3xl bg-slate-950 px-7 py-12 text-center shadow-2xl sm:px-16 sm:py-16">
                    <div className="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-white/10 text-primary-300"><IconBrandGithub size={27} /></div>
                    <h2 className="mt-6 text-3xl font-extrabold tracking-tight text-white sm:text-4xl">{t("cta.title")}</h2>
                    <p className="mx-auto mt-4 max-w-2xl text-lg leading-7 text-slate-300">{t("cta.desc")}</p>
                    <div className="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
                        <Link href="/setup" className="inline-flex items-center justify-center gap-2 rounded-xl bg-primary-500 px-6 py-3.5 font-semibold text-white transition hover:bg-primary-400">{t("demo.cta")}<IconArrowRight size={18} /></Link>
                        <Link href="/dokumentasi" className="inline-flex items-center justify-center gap-2 rounded-xl border border-white/20 px-6 py-3.5 font-semibold text-white transition hover:bg-white/10">{t("install.docs")}</Link>
                    </div>
                </div>
            </section>
        </PublicLayout>
    );
}
