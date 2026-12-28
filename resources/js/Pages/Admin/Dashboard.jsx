import React from 'react';
import { Head, Link } from '@inertiajs/react';
import AdminLayout from '../../Layouts/AdminLayout';

export default function Dashboard() {
    const actions = (
        <>
            <Link href="/dns-admin/campaigns" className="btn btn-sm btn-light-primary me-2 fw-bold">
                <i className="ki-outline ki-plus fs-6 me-1"></i> Buat Campaign
            </Link>
            <Link href="/dns-admin/donations" className="btn btn-sm btn-primary fw-bold">
                <i className="ki-outline ki-verify fs-6 me-1"></i> Verifikasi Donasi
            </Link>
        </>
    );

    return (
        <AdminLayout title="Default Dashboard" breadcrumbs={[{ label: 'Dashboards', link: '#' }, { label: 'Default' }]} actions={actions}>
            <Head title="Dashboard - OpenDonasi Admin Metronic" />

            {/* Metronic Demo 39 KPI Card Grid */}
            <div className="row g-5 gx-xl-10 mb-5 mb-xl-10">
                {/* Card 1: Total Donasi */}
                <div className="col-md-6 col-lg-6 col-xl-3 mb-md-5 mb-xl-10">
                    <div className="card card-flush h-md-100">
                        <div className="card-header pt-5">
                            <div className="card-title d-flex flex-column">
                                <div className="d-flex align-items-center mb-2">
                                    <span className="fs-4 fw-semibold text-gray-500 align-self-start me-1">Rp</span>
                                    <span className="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">485,250K</span>
                                    <span className="badge badge-light-success fs-base">
                                        <i className="ki-outline ki-arrow-up fs-5 text-success ms-n1"></i>14.5%
                                    </span>
                                </div>
                                <span className="text-gray-500 pt-1 fw-semibold fs-6">Total Donasi Terkumpul</span>
                            </div>
                        </div>
                        <div className="card-body d-flex align-items-end pt-0">
                            <div className="d-flex align-items-center flex-column mt-3 w-100">
                                <div className="d-flex justify-content-between w-100 mt-auto mb-2">
                                    <span className="fw-bold fs-6 text-gray-900">Target Rp 500.000.000</span>
                                    <span className="fw-bold fs-6 text-gray-500">97%</span>
                                </div>
                                <div className="h-8px w-100 bg-light-success rounded">
                                    <div className="bg-success rounded h-8px" style={{ width: '97%' }}></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Card 2: Total Donatur */}
                <div className="col-md-6 col-lg-6 col-xl-3 mb-md-5 mb-xl-10">
                    <div className="card card-flush h-md-100">
                        <div className="card-header pt-5">
                            <div className="card-title d-flex flex-column">
                                <div className="d-flex align-items-center mb-2">
                                    <span className="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">1,420</span>
                                    <span className="badge badge-light-success fs-base">
                                        <i className="ki-outline ki-arrow-up fs-5 text-success ms-n1"></i>8.2%
                                    </span>
                                </div>
                                <span className="text-gray-500 pt-1 fw-semibold fs-6">Donatur Terdaftar (CRM)</span>
                            </div>
                        </div>
                        <div className="card-body d-flex align-items-end pt-0">
                            <div className="d-flex align-items-center flex-column mt-3 w-100">
                                <div className="d-flex justify-content-between w-100 mt-auto mb-2">
                                    <span className="fw-bold fs-6 text-gray-900">324 Regular Donors</span>
                                    <span className="fw-bold fs-6 text-gray-500">85% Active</span>
                                </div>
                                <div className="h-8px w-100 bg-light-primary rounded">
                                    <div className="bg-primary rounded h-8px" style={{ width: '85%' }}></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Card 3: Campaign Donasi */}
                <div className="col-md-6 col-lg-6 col-xl-3 mb-md-5 mb-xl-10">
                    <div className="card card-flush h-md-100">
                        <div className="card-header pt-5">
                            <div className="card-title d-flex flex-column">
                                <div className="d-flex align-items-center mb-2">
                                    <span className="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">12</span>
                                    <span className="badge badge-light-primary fs-base">Aktif</span>
                                </div>
                                <span className="text-gray-500 pt-1 fw-semibold fs-6">Campaign Fundraising</span>
                            </div>
                        </div>
                        <div className="card-body d-flex align-items-end pt-0">
                            <div className="d-flex align-items-center flex-column mt-3 w-100">
                                <div className="d-flex justify-content-between w-100 mt-auto mb-2">
                                    <span className="fw-bold fs-6 text-gray-900">4 Target 100% Selesai</span>
                                    <span className="fw-bold fs-6 text-gray-500">33%</span>
                                </div>
                                <div className="h-8px w-100 bg-light-info rounded">
                                    <div className="bg-info rounded h-8px" style={{ width: '33%' }}></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Card 4: Penyaluran Realisasi */}
                <div className="col-md-6 col-lg-6 col-xl-3 mb-md-5 mb-xl-10">
                    <div className="card card-flush h-md-100">
                        <div className="card-header pt-5">
                            <div className="card-title d-flex flex-column">
                                <div className="d-flex align-items-center mb-2">
                                    <span className="fs-4 fw-semibold text-gray-500 align-self-start me-1">Rp</span>
                                    <span className="fs-2hx fw-bold text-gray-900 me-2 lh-1 ls-n2">310,800K</span>
                                    <span className="badge badge-light-warning fs-base">64%</span>
                                </div>
                                <span className="text-gray-500 pt-1 fw-semibold fs-6">Realisasi Penyaluran</span>
                            </div>
                        </div>
                        <div className="card-body d-flex align-items-end pt-0">
                            <div className="d-flex align-items-center flex-column mt-3 w-100">
                                <div className="d-flex justify-content-between w-100 mt-auto mb-2">
                                    <span className="fw-bold fs-6 text-gray-900">2,850 Penerima Manfaat</span>
                                    <span className="fw-bold fs-6 text-gray-500">64% Realisasi</span>
                                </div>
                                <div className="h-8px w-100 bg-light-warning rounded">
                                    <div className="bg-warning rounded h-8px" style={{ width: '64%' }}></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {/* Metronic Widget Table Section */}
            <div className="row g-5 g-xl-10 mb-5 mb-xl-10">
                <div className="col-xl-8">
                    <div className="card card-flush h-xl-100">
                        <div className="card-header pt-7">
                            <h3 className="card-title align-items-start flex-column">
                                <span className="card-label fw-bold text-gray-900">Transaksi Donasi Terkini</span>
                                <span className="text-gray-500 mt-1 fw-semibold fs-6">Real-time transaksi donasi dari berbagai payment channel</span>
                            </h3>
                            <div className="card-toolbar">
                                <Link href="/dns-admin/donations" className="btn btn-sm btn-light-primary fw-bold">
                                    Lihat Semua Donasi
                                </Link>
                            </div>
                        </div>

                        <div className="card-body pt-5">
                            <div className="table-responsive">
                                <table className="table align-middle table-row-dashed fs-6 gy-5">
                                    <thead>
                                        <tr className="text-start text-gray-400 fw-bold fs-7 text-uppercase gs-0">
                                            <th className="min-w-150px">Donatur</th>
                                            <th className="min-w-150px">Campaign</th>
                                            <th className="min-w-100px text-end">Nominal</th>
                                            <th className="min-w-100px text-end">Metode</th>
                                            <th className="min-w-100px text-end">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody className="fw-semibold text-gray-600">
                                        <tr>
                                            <td>
                                                <div className="d-flex align-items-center">
                                                    <div className="symbol symbol-40px me-3">
                                                        <img src="/assets/media/avatars/300-6.jpg" alt="" />
                                                    </div>
                                                    <div className="d-flex flex-column">
                                                        <a href="#" className="text-gray-800 text-hover-primary fw-bold">Hamba Allah</a>
                                                        <span className="text-muted fs-7">anonim@opendonasi.id</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Bantuan Darurat Bencana Banjir Demak</td>
                                            <td className="text-end fw-bold text-gray-900">Rp 500.000</td>
                                            <td className="text-end"><span className="badge badge-light-primary">QRIS</span></td>
                                            <td className="text-end"><span className="badge badge-light-success">Paid</span></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div className="d-flex align-items-center">
                                                    <div className="symbol symbol-40px me-3">
                                                        <img src="/assets/media/avatars/300-1.jpg" alt="" />
                                                    </div>
                                                    <div className="d-flex flex-column">
                                                        <a href="#" className="text-gray-800 text-hover-primary fw-bold">Ahmad Fauzi</a>
                                                        <span className="text-muted fs-7">ahmad.fauzi@gmail.com</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Beasiswa Santri Penghafal Al-Qur'an</td>
                                            <td className="text-end fw-bold text-gray-900">Rp 1.500.000</td>
                                            <td className="text-end"><span className="badge badge-light-warning">BCA Manual</span></td>
                                            <td className="text-end"><span className="badge badge-light-warning">Pending</span></td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <div className="d-flex align-items-center">
                                                    <div className="symbol symbol-40px me-3">
                                                        <img src="/assets/media/avatars/300-5.jpg" alt="" />
                                                    </div>
                                                    <div className="d-flex flex-column">
                                                        <a href="#" className="text-gray-800 text-hover-primary fw-bold">Siti Rahmawati</a>
                                                        <span className="text-muted fs-7">siti.rahma@yahoo.com</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Renovasi Masjid Baitul Jannah</td>
                                            <td className="text-end fw-bold text-gray-900">Rp 200.000</td>
                                            <td className="text-end"><span className="badge badge-light-info">Tripay VA</span></td>
                                            <td className="text-end"><span className="badge badge-light-success">Paid</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {/* Right Side: Quick Organization Overview */}
                <div className="col-xl-4">
                    <div className="card card-flush h-xl-100">
                        <div className="card-header pt-7">
                            <h3 className="card-title align-items-start flex-column">
                                <span className="card-label fw-bold text-gray-900">Identitas Client</span>
                                <span className="text-gray-500 mt-1 fw-semibold fs-6">Konfigurasi Independen</span>
                            </h3>
                        </div>
                        <div className="card-body pt-5">
                            <div className="d-flex align-items-center mb-7">
                                <div className="symbol symbol-50px me-4">
                                    <span className="symbol-label bg-light-primary text-primary fw-bold fs-3">YP</span>
                                </div>
                                <div className="d-flex flex-column">
                                    <a href="#" className="text-gray-900 text-hover-primary fs-6 fw-bold">Yayasan Peduli Ummat</a>
                                    <span className="text-muted fw-bold">Domain: peduliummat.or.id</span>
                                </div>
                            </div>
                            <div className="separator separator-dashed my-4"></div>
                            <div className="mb-4">
                                <span className="fs-7 fw-bold text-gray-800 d-block">Status Codebase:</span>
                                <span className="badge badge-light-success fw-bold">Single Codebase Baseline</span>
                            </div>
                            <div className="mb-4">
                                <span className="fs-7 fw-bold text-gray-800 d-block">Database Isolation:</span>
                                <span className="badge badge-light-info fw-bold">Independent DB (DB-PeduliUmmat)</span>
                            </div>
                            <div className="pt-4">
                                <Link href="/dns-admin/settings" className="btn btn-primary w-100 fw-bold">
                                    <i className="ki-outline ki-geolocation me-2"></i> Pengaturan Branding
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </AdminLayout>
    );
}
