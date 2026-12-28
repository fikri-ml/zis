import React from 'react';

export default function Footer() {
    return (
        <div id="kt_app_footer" className="app-footer mt-auto py-3">
            <div className="app-container container-fluid d-flex flex-column flex-md-row flex-center flex-md-stack py-3">
                <div className="text-gray-900 order-2 order-md-1">
                    <span className="text-muted fw-semibold me-1">2026©</span>
                    <a href="https://opendonasi.id" target="_blank" rel="noreferrer" className="text-gray-800 text-hover-primary fw-bold text-decoration-none">
                        OpenDonasi Core v2.0
                    </a>
                    <span className="text-muted ms-2 fs-8">— One Codebase, Multiple Independent Websites.</span>
                </div>
                <ul className="menu menu-gray-600 menu-hover-primary fw-semibold order-1 mb-2 mb-md-0 fs-7">
                    <li className="menu-item">
                        <a href="#" className="menu-link px-2 text-muted text-hover-primary">Dokumentasi PRD</a>
                    </li>
                    <li className="menu-item">
                        <a href="#" className="menu-link px-2 text-muted text-hover-primary">Support</a>
                    </li>
                </ul>
            </div>
        </div>
    );
}
