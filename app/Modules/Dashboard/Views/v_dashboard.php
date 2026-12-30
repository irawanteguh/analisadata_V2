<section class="dashboard-layout app-card-layout" data-rows-url="<?= esc($dashboardRowsUrl, 'attr') ?>" data-empty-state-scope data-empty-title="Belum ada data kunjungan pada periode ini" aria-label="Analisis kunjungan pasien">
<div class="d-flex align-items-center flex-wrap gap-3 mb-4">
    <p id="dashboard-data-status" class="text-muted fs-7 mb-0" role="status" aria-live="polite" hidden></p>
    <button type="button" id="dashboard-retry" class="btn btn-sm btn-light app-action" hidden>Coba lagi</button>
</div>
<div class="row g-5 align-items-stretch">
	<div class="col-12 col-xxl-7">
		<div class="card card-flush">
			<div class="card-header pt-5">
				<h3 class="card-title align-items-start flex-column">
					<span class="card-label fw-bolder fs-3 mb-1">Kunjungan Pasien</span>
					<span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Periode Tanggal Masuk</span>
				</h3>
				<div class="card-toolbar m-0 app-card-toolbar">
					<ul class="nav nav-tabs nav-line-tabs nav-stretch fs-6 border-0 fw-bolder" role="tablist">
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabigd" id="tabigd-tab" aria-controls="tabigd" aria-selected="true">IGD</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabrjall" id="tabrjall-tab" aria-controls="tabrjall" aria-selected="false">Rawat Jalan All</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabrj" id="tabrj-tab" aria-controls="tabrj" aria-selected="false">Rawat Jalan Non Executive</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabexecutive" id="tabexecutive-tab" aria-controls="tabexecutive" aria-selected="false">Rawat Jalan Executive</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabmcu" id="tabmcu-tab" aria-controls="tabmcu" aria-selected="false">MCU</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabri" id="tabri-tab" aria-controls="tabri" aria-selected="false">Rawat Inap</a>
						</li>
					</ul>
					<button type="button" class="btn btn-clean btn-sm btn-icon app-action" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" aria-label="Aksi dan unduh data">
						<span class="svg-icon svg-icon-3">
							<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
								<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
									<rect x="5" y="5" width="5" height="5" rx="1" fill="#000000" />
									<rect x="14" y="5" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
									<rect x="5" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
									<rect x="14" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								</g>
							</svg>
						</span>
					</button>
					<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3" data-kt-menu="true">
						<div class="menu-item px-3">
							<div class="menu-content text-muted pb-2 px-3 fs-7">Actions</div>
						</div>
						<div class="menu-item px-3">
							<a href="#" class="menu-link px-3 app-action" id="btndownloaddatakunjungan_table"><span class="menu-icon"><i class="bi bi-file-earmark-excel" aria-hidden="true"></i></span><span class="menu-title">Download Excel</span></a>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body py-3">
				<div class="tab-content">
					<div id="tabigd" class="card-body p-0 tab-pane fade show active" role="tabpanel" aria-labelledby="tabigd-tab">
						<div class="card-rounded-bottom" id="grafikkunjunganigd" data-empty-chart></div>
					</div>
					<div id="tabrjall" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabrjall-tab">
						<div class="card-rounded-bottom" id="grafikkunjunganrjall" data-empty-chart></div>
					</div>
					<div id="tabrj" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabrj-tab">
						<div class="card-rounded-bottom" id="grafikkunjunganrjnonexecutive" data-empty-chart></div>
					</div>
					<div id="tabexecutive" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabexecutive-tab">
						<div class="card-rounded-bottom" id="grafikkunjunganexecutive" data-empty-chart></div>
					</div>
					<div id="tabmcu" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabmcu-tab">
						<div class="card-rounded-bottom" id="grafikkunjunganmcu" data-empty-chart></div>
					</div>
					<div id="tabri" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabri-tab">
						<div class="card-rounded-bottom" id="grafikkunjunganri" data-empty-chart></div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-12 col-xxl-5">
		<div class="card card-flush">
			<div class="card-header pt-5">
				<h3 class="card-title align-items-start flex-column">
					<span class="card-label fw-bolder fs-3 mb-1">Kunjungan Berdasarkan Provider</span>
					<span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Provider</span>
				</h3>
				<div class="card-toolbar m-0 app-card-toolbar">
					<ul class="nav nav-tabs nav-line-tabs nav-stretch fs-6 border-0 fw-bolder" role="tablist">
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabchartigdprovider" id="tabchartigdprovider-tab" aria-controls="tabchartigdprovider" aria-selected="true">IGD</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabchartrjprovider" id="tabchartrjprovider-tab" aria-controls="tabchartrjprovider" aria-selected="false">Rawat Jalan</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabchartriprovider" id="tabchartriprovider-tab" aria-controls="tabchartriprovider" aria-selected="false">Rawat Inap</a>
						</li>
					</ul>
					<button type="button" class="btn btn-clean btn-sm btn-icon app-action" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" aria-label="Aksi dan unduh data">
						<span class="svg-icon svg-icon-3">
							<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
								<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
									<rect x="5" y="5" width="5" height="5" rx="1" fill="#000000" />
									<rect x="14" y="5" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
									<rect x="5" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
									<rect x="14" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								</g>
							</svg>
						</span>
					</button>
					<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3" data-kt-menu="true">
						<div class="menu-item px-3">
							<div class="menu-content text-muted pb-2 px-3 fs-7">Actions</div>
						</div>
						<div class="menu-item px-3">
							<a href="#" class="menu-link px-3 app-action" id="btndownloaddatakunjunganprovider_table"><span class="menu-icon"><i class="bi bi-file-earmark-excel" aria-hidden="true"></i></span><span class="menu-title">Download Excel</span></a>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body py-3">
				<div class="tab-content">
					<div id="tabchartigdprovider" class="card-body p-0 tab-pane fade show active" role="tabpanel" aria-labelledby="tabchartigdprovider-tab">
						<div class="card-rounded-bottom" id="grafikkunjunganigdprovider" data-empty-chart></div>
					</div>
					<div id="tabchartrjprovider" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabchartrjprovider-tab">
						<div class="card-rounded-bottom" id="grafikkunjunganrjprovider" data-empty-chart></div>
					</div>
					<div id="tabchartriprovider" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabchartriprovider-tab">
						<div class="card-rounded-bottom" id="grafikkunjunganriprovider" data-empty-chart></div>
					</div>
				</div>
			</div>
		</div>
	</div> 
</div>

<div class="col-12 dashboard-detail">
	<div class="card card-flush">
		<div class="card-header pt-5">
			<h3 class="card-title align-items-start flex-column">
				<span class="card-label fw-bolder fs-3 mb-1">Kunjungan IGD Per Bulan</span>
				<span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Periode Tanggal Masuk</span>
			</h3>
			<div class="card-toolbar m-0 app-card-toolbar">
				<ul class="nav nav-tabs nav-line-tabs nav-stretch fs-6 border-0 fw-bolder" role="tablist">
					<!-- <li class="nav-item" role="presentation">
						<a class="nav-link justify-content-center " data-bs-toggle="tab" role="tab" href="#tabigddokter" id="tabigddokter-tab" aria-controls="tabigddokter" aria-selected="false">Dokter</a>
					</li> -->
					<li class="nav-item" role="presentation">
						<a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabigdprovider" id="tabigdprovider-tab" aria-controls="tabigdprovider" aria-selected="true">Provider</a>
					</li>
				</ul>
				<button type="button" class="btn btn-clean btn-sm btn-icon app-action" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" aria-label="Aksi dan unduh data">
					<span class="svg-icon svg-icon-3">
						<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<rect x="5" y="5" width="5" height="5" rx="1" fill="#000000" />
								<rect x="14" y="5" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="5" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="14" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
							</g>
						</svg>
					</span>
				</button>
				<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3" data-kt-menu="true">
					<div class="menu-item px-3">
						<div class="menu-content text-muted pb-2 px-3 fs-7">Actions</div>
					</div>
					<div class="menu-item px-3">
						<a href="#" class="menu-link px-3 app-action" id="btndownloaddatadetailigd_table"><span class="menu-icon"><i class="bi bi-file-earmark-excel" aria-hidden="true"></i></span><span class="menu-title">Download Excel</span></a>
					</div>
				</div>
			</div>
		</div>
		<div class="card-body py-3">
			<div class="tab-content">
				<!-- <div id="tabigddokter" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabigddokter-tab">
					<div class="table-responsive">
						<table class="table align-middle table-row-dashed fs-8 gy-2" id="datadokterigd_table">
							<thead class="align-middle">
								<tr class="fw-bolder text-muted bg-light">
									<th class="ps-4 rounded-start">#</th>
									<th>NAMA DOKTER</th>
									<th>JAN</th>
									<th>FEB</th>
									<th>MAR</th>
									<th>APR</th>
									<th>MEI</th>
									<th>JUN</th>
									<th>JUL</th>
									<th>AUG</th>
									<th>SEP</th>
									<th>OKT</th>
									<th>NOV</th>
									<th>DES</th>	
									<th class="pe-4 rounded-end text-end">TOTAL</th>
								</tr>
							</thead>
							<tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatadokterigd"></tbody>
							<tfoot id="footerdatadokterigd"></tfoot>
						</table>
					</div>
				</div> -->
				<div id="tabigdprovider" class="card-body p-0 tab-pane fade show active" role="tabpanel" aria-labelledby="tabigdprovider-tab">
					<div class="table-responsive">
						<table class="table align-middle table-row-dashed fs-8 gy-2" id="dataigdprovider_table">
							<thead class="align-middle">
								<tr class="fw-bolder text-muted bg-light">
									<th class="ps-4 rounded-start">#</th>
									<th>PROVIDER</th>
									<th>JAN</th>
									<th>FEB</th>
									<th>MAR</th>
									<th>APR</th>
									<th>MEI</th>
									<th>JUN</th>
									<th>JUL</th>
									<th>AUG</th>
									<th>SEP</th>
									<th>OKT</th>
									<th>NOV</th>
									<th>DES</th>	
									<th class="pe-4 rounded-end text-end">TOTAL</th>
								</tr>
							</thead>
							<tbody data-empty-table class="text-gray-600 fw-bold" id="resultdataigdprovider"></tbody>
							<tfoot id="footerdataigdprovider"></tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="col-12 dashboard-detail">
	<div class="card card-flush">
		<div class="card-header pt-5">
			<h3 class="card-title align-items-start flex-column">
				<span class="card-label fw-bolder fs-3 mb-1">Kunjungan Rawat Jalan Per Bulan Non Executive dan Executive</span>
				<span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Periode Tanggal Masuk</span>
			</h3>
			<div class="card-toolbar m-0 app-card-toolbar">
				<ul class="nav nav-tabs nav-line-tabs nav-stretch fs-6 border-0 fw-bolder" role="tablist">
					<li class="nav-item" role="presentation">
						<a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabpoli" id="tabpoli-tab" aria-controls="tabpoli" aria-selected="true">Poliklinik</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabdokter" id="tabdokter-tab" aria-controls="tabdokter" aria-selected="false">Dokter</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabprovider" id="tabprovider-tab" aria-controls="tabprovider" aria-selected="false">Provider</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabpatientdisability" id="tabpatientdisability-tab" aria-controls="tabpatientdisability" aria-selected="false">Patient Disability</a>
					</li>
				</ul>
				<button type="button" class="btn btn-clean btn-sm btn-icon app-action" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" aria-label="Aksi dan unduh data">
					<span class="svg-icon svg-icon-3">
						<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<rect x="5" y="5" width="5" height="5" rx="1" fill="#000000" />
								<rect x="14" y="5" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="5" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="14" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
							</g>
						</svg>
					</span>
				</button>
				<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3" data-kt-menu="true">
					<div class="menu-item px-3">
						<div class="menu-content text-muted pb-2 px-3 fs-7">Actions</div>
					</div>
					<div class="menu-item px-3">
						<a href="#" class="menu-link px-3 app-action" id="datapoliklinik_table_downloadexcel"><span class="menu-icon"><i class="bi bi-file-earmark-excel" aria-hidden="true"></i></span><span class="menu-title">Download Excel</span></a>
					</div>
				</div>
			</div>
		</div>
		<div class="card-body py-3">
			<div class="tab-content">
				<div id="tabpoli" class="card-body p-0 tab-pane fade show active" role="tabpanel" aria-labelledby="tabpoli-tab">
					<div class="table-responsive">
						<table class="table align-middle table-row-dashed fs-8 gy-2" id="datapoliklinik_table">
							<thead class="align-middle">
								<tr class="fw-bolder text-muted bg-light">
									<th class="ps-4 rounded-start">#</th>
									<th>POLIKLINIK</th>
									<th class="text-end">JAN</th>
									<th class="text-end">FEB</th>
									<th class="text-end">MAR</th>
									<th class="text-end">APR</th>
									<th class="text-end">MEI</th>
									<th class="text-end">JUN</th>
									<th class="text-end">JUL</th>
									<th class="text-end">AUG</th>
									<th class="text-end">SEP</th>
									<th class="text-end">OKT</th>
									<th class="text-end">NOV</th>
									<th class="text-end">DES</th>	
									<th class="pe-4 rounded-end text-end">TOTAL</th>
								</tr>
							</thead>
							<tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatapoliklinik"></tbody>
							<tfoot id="footerdatapoliklinik"></tfoot>
						</table>
					</div>
				</div>
				<div id="tabdokter" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabdokter-tab">
					<div class="table-responsive">
						<table class="table align-middle table-row-dashed fs-8 gy-2" id="datadokter_table">
							<thead class="align-middle">
								<tr class="fw-bolder text-muted bg-light">
									<th class="ps-4 rounded-start">#</th>
									<th>NAMA DOKTER</th>
									<th>SMF</th>
									<th>JAN</th>
									<th>FEB</th>
									<th>MAR</th>
									<th>APR</th>
									<th>MEI</th>
									<th>JUN</th>
									<th>JUL</th>
									<th>AUG</th>
									<th>SEP</th>
									<th>OKT</th>
									<th>NOV</th>
									<th>DES</th>	
									<th class="pe-4 rounded-end text-end">TOTAL</th>
								</tr>
							</thead>
							<tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatadokter"></tbody>
							<tfoot id="footerdatadokter"></tfoot>
						</table>
					</div>
				</div>
				<div id="tabprovider" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabprovider-tab">
					<div class="table-responsive">
						<table class="table align-middle table-row-dashed fs-8 gy-2" id="dataprovider_table">
							<thead class="align-middle">
								<tr class="fw-bolder text-muted bg-light">
									<th class="ps-4 rounded-start">#</th>
									<th>PROVIDER</th>
									<th>JAN</th>
									<th>FEB</th>
									<th>MAR</th>
									<th>APR</th>
									<th>MEI</th>
									<th>JUN</th>
									<th>JUL</th>
									<th>AUG</th>
									<th>SEP</th>
									<th>OKT</th>
									<th>NOV</th>
									<th>DES</th>	
									<th class="pe-4 rounded-end text-end">TOTAL</th>
								</tr>
							</thead>
							<tbody data-empty-table class="text-gray-600 fw-bold" id="resultdataprovider"></tbody>
							<tfoot id="footerdataprovider"></tfoot>
						</table>
					</div>
				</div>
				<div id="tabpatientdisability" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabpatientdisability-tab">
					<div class="table-responsive">
						<table class="table align-middle table-row-dashed fs-8 gy-2" id="datapoliklinikpatientdisability_table">
							<thead class="align-middle">
								<tr class="fw-bolder text-muted bg-light">
									<th class="ps-4 rounded-start">#</th>
									<th>POLIKLINIK</th>
									<th class="text-end">JAN</th>
									<th class="text-end">FEB</th>
									<th class="text-end">MAR</th>
									<th class="text-end">APR</th>
									<th class="text-end">MEI</th>
									<th class="text-end">JUN</th>
									<th class="text-end">JUL</th>
									<th class="text-end">AGU</th>
									<th class="text-end">SEP</th>
									<th class="text-end">OKT</th>
									<th class="text-end">NOV</th>
									<th class="text-end">DES</th>
									<th class="pe-4 rounded-end text-end">TOTAL</th>
								</tr>
							</thead>
							<tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatapoliklinikpatientdisability"></tbody>
							<tfoot id="footerdatapoliklinikpatientdisability"></tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<div class="col-12 dashboard-detail">
    <div class="card card-flush">
        <div class="card-header pt-5">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder fs-3 mb-1">Kunjungan Rawat Jalan Per Bulan Non Executive</span>
                <span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Periode Tanggal Masuk</span>
            </h3>
            <div class="card-toolbar m-0 app-card-toolbar">
                <ul class="nav nav-tabs nav-line-tabs nav-stretch fs-6 border-0 fw-bolder" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabpolinonexecutive" id="tabpolinonexecutive-tab" aria-controls="tabpolinonexecutive" aria-selected="true">Poliklinik</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabdokternonexecutive" id="tabdokternonexecutive-tab" aria-controls="tabdokternonexecutive" aria-selected="false">Dokter</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabprovidernonexecutive" id="tabprovidernonexecutive-tab" aria-controls="tabprovidernonexecutive" aria-selected="false">Provider</a>
                    </li>
                </ul>
                <button type="button" class="btn btn-clean btn-sm btn-icon app-action" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" aria-label="Aksi dan unduh data">
                    <span class="svg-icon svg-icon-3">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="5" y="5" width="5" height="5" rx="1" fill="#000000" />
                                <rect x="14" y="5" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
                                <rect x="5" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
                                <rect x="14" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
                            </g>
                        </svg>
                    </span>
                </button>
                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3" data-kt-menu="true">
                    <div class="menu-item px-3">
                        <div class="menu-content text-muted pb-2 px-3 fs-7">Actions</div>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 app-action" id="btndownloaddatadetailrjnonexecutive_table"><span class="menu-icon"><i class="bi bi-file-earmark-excel" aria-hidden="true"></i></span><span class="menu-title">Download Excel</span></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body py-3">
            <div class="tab-content">
                <div id="tabpolinonexecutive" class="card-body p-0 tab-pane fade show active" role="tabpanel" aria-labelledby="tabpolinonexecutive-tab">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-8 gy-2" id="datapolikliniknonexecutive_table">
                            <thead class="align-middle">
                                <tr class="fw-bolder text-muted bg-light">
                                    <th class="ps-4 rounded-start">#</th>
                                    <th>POLIKLINIK</th>
                                    <th class="text-end">JAN</th>
                                    <th class="text-end">FEB</th>
                                    <th class="text-end">MAR</th>
                                    <th class="text-end">APR</th>
                                    <th class="text-end">MEI</th>
                                    <th class="text-end">JUN</th>
                                    <th class="text-end">JUL</th>
                                    <th class="text-end">AUG</th>
                                    <th class="text-end">SEP</th>
                                    <th class="text-end">OKT</th>
                                    <th class="text-end">NOV</th>
                                    <th class="text-end">DES</th>
                                    <th class="pe-4 rounded-end text-end">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatapolikliniknonexecutive"></tbody>
                            <tfoot id="footerdatapolikliniknonexecutive"></tfoot>
                        </table>
                    </div>
                </div>
                <div id="tabdokternonexecutive" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabdokternonexecutive-tab">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-8 gy-2" id="datadokternonexecutive_table">
                            <thead class="align-middle">
                                <tr class="fw-bolder text-muted bg-light">
                                    <th class="ps-4 rounded-start">#</th>
                                    <th>NAMA DOKTER</th>
                                    <th>JAN</th>
                                    <th>FEB</th>
                                    <th>MAR</th>
                                    <th>APR</th>
                                    <th>MEI</th>
                                    <th>JUN</th>
                                    <th>JUL</th>
                                    <th>AUG</th>
                                    <th>SEP</th>
                                    <th>OKT</th>
                                    <th>NOV</th>
                                    <th>DES</th>
                                    <th class="pe-4 rounded-end text-end">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatadokternonexecutive"></tbody>
                            <tfoot id="footerdatadokternonexecutive"></tfoot>
                        </table>
                    </div>
                </div>
                <div id="tabprovidernonexecutive" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabprovidernonexecutive-tab">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-8 gy-2" id="dataprovidernonexecutive_table">
                            <thead class="align-middle">
                                <tr class="fw-bolder text-muted bg-light">
                                    <th class="ps-4 rounded-start">#</th>
                                    <th>PROVIDER</th>
                                    <th>JAN</th>
                                    <th>FEB</th>
                                    <th>MAR</th>
                                    <th>APR</th>
                                    <th>MEI</th>
                                    <th>JUN</th>
                                    <th>JUL</th>
                                    <th>AUG</th>
                                    <th>SEP</th>
                                    <th>OKT</th>
                                    <th>NOV</th>
                                    <th>DES</th>
                                    <th class="pe-4 rounded-end text-end">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody data-empty-table class="text-gray-600 fw-bold" id="resultdataprovidernonexecutive"></tbody>
                            <tfoot id="footerdataprovidernonexecutive"></tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-12 dashboard-detail">
    <div class="card card-flush">
        <div class="card-header pt-5">
            <h3 class="card-title align-items-start flex-column">
                <span class="card-label fw-bolder fs-3 mb-1">Kunjungan Rawat Jalan Per Bulan Executive</span>
                <span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Periode Tanggal Masuk</span>
            </h3>
            <div class="card-toolbar m-0 app-card-toolbar">
                <ul class="nav nav-tabs nav-line-tabs nav-stretch fs-6 border-0 fw-bolder" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabpoliexecutive" id="tabpoliexecutive-tab" aria-controls="tabpoliexecutive" aria-selected="true">Poliklinik</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabdokterexecutive" id="tabdokterexecutive-tab" aria-controls="tabdokterexecutive" aria-selected="false">Dokter</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabproviderexecutive" id="tabproviderexecutive-tab" aria-controls="tabproviderexecutive" aria-selected="false">Provider</a>
                    </li>
                </ul>
                <button type="button" class="btn btn-clean btn-sm btn-icon app-action" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" aria-label="Aksi dan unduh data">
					<span class="svg-icon svg-icon-3">
						<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<rect x="5" y="5" width="5" height="5" rx="1" fill="#000000" />
								<rect x="14" y="5" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="5" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="14" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
							</g>
						</svg>
					</span>
				</button>
                <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3" data-kt-menu="true">
                    <div class="menu-item px-3">
                        <div class="menu-content text-muted pb-2 px-3 fs-7">Actions</div>
                    </div>
                    <div class="menu-item px-3">
                        <a href="#" class="menu-link px-3 app-action" id="btndownloaddatadetailrjexecutive_table"><span class="menu-icon"><i class="bi bi-file-earmark-excel" aria-hidden="true"></i></span><span class="menu-title">Download Excel</span></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body py-3">
            <div class="tab-content">
                <div id="tabpoliexecutive" class="card-body p-0 tab-pane fade show active" role="tabpanel" aria-labelledby="tabpoliexecutive-tab">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-8 gy-2" id="datapoliklinikexecutive_table">
                            <thead class="align-middle">
                                <tr class="fw-bolder text-muted bg-light">
                                    <th class="ps-4 rounded-start">#</th>
                                    <th>POLIKLINIK</th>
                                    <th class="text-end">JAN</th>
                                    <th class="text-end">FEB</th>
                                    <th class="text-end">MAR</th>
                                    <th class="text-end">APR</th>
                                    <th class="text-end">MEI</th>
                                    <th class="text-end">JUN</th>
                                    <th class="text-end">JUL</th>
                                    <th class="text-end">AUG</th>
                                    <th class="text-end">SEP</th>
                                    <th class="text-end">OKT</th>
                                    <th class="text-end">NOV</th>
                                    <th class="text-end">DES</th>
                                    <th class="pe-4 rounded-end text-end">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatapoliklinikexecutive"></tbody>
                            <tfoot id="footerdatapoliklinikexecutive"></tfoot>
                        </table>
                    </div>
                </div>
                <div id="tabdokterexecutive" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabdokterexecutive-tab">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-8 gy-2" id="datadokterexecutive_table">
                            <thead class="align-middle">
                                <tr class="fw-bolder text-muted bg-light">
                                    <th class="ps-4 rounded-start">#</th>
                                    <th>NAMA DOKTER</th>
                                    <th>JAN</th>
                                    <th>FEB</th>
                                    <th>MAR</th>
                                    <th>APR</th>
                                    <th>MEI</th>
                                    <th>JUN</th>
                                    <th>JUL</th>
                                    <th>AUG</th>
                                    <th>SEP</th>
                                    <th>OKT</th>
                                    <th>NOV</th>
                                    <th>DES</th>
                                    <th class="pe-4 rounded-end text-end">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatadokterexecutive"></tbody>
                            <tfoot id="footerdatadokterexecutive"></tfoot>
                        </table>
                    </div>
                </div>
                <div id="tabproviderexecutive" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabproviderexecutive-tab">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-8 gy-2" id="dataproviderexecutive_table">
                            <thead class="align-middle">
                                <tr class="fw-bolder text-muted bg-light">
                                    <th class="ps-4 rounded-start">#</th>
                                    <th>PROVIDER</th>
                                    <th>JAN</th>
                                    <th>FEB</th>
                                    <th>MAR</th>
                                    <th>APR</th>
                                    <th>MEI</th>
                                    <th>JUN</th>
                                    <th>JUL</th>
                                    <th>AUG</th>
                                    <th>SEP</th>
                                    <th>OKT</th>
                                    <th>NOV</th>
                                    <th>DES</th>
                                    <th class="pe-4 rounded-end text-end">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody data-empty-table class="text-gray-600 fw-bold" id="resultdataproviderexecutive"></tbody>
                            <tfoot id="footerdataproviderexecutive"></tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-12 dashboard-detail">
	<div class="card card-flush">
		<div class="card-header pt-5">
			<h3 class="card-title align-items-start flex-column">
				<span class="card-label fw-bolder fs-3 mb-1">Kunjungan Medical Check Up</span>
				<span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Periode Tanggal Masuk</span>
			</h3>
			<div class="card-toolbar m-0 app-card-toolbar">
				<ul class="nav nav-tabs nav-line-tabs nav-stretch fs-6 border-0 fw-bolder" role="tablist">
					<li class="nav-item" role="presentation">
						<a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabpaketmcu" id="tabpaketmcu-tab" aria-controls="tabpaketmcu" aria-selected="true">Paket MCU</a>
					</li>
					<li class="nav-item" role="presentation">
                        <a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabprovidermcu" id="tabprovidermcu-tab" aria-controls="tabprovidermcu" aria-selected="false">Provider</a>
                    </li>
				</ul>
				<button type="button" class="btn btn-clean btn-sm btn-icon app-action" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" aria-label="Aksi dan unduh data">
					<span class="svg-icon svg-icon-3">
						<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<rect x="5" y="5" width="5" height="5" rx="1" fill="#000000" />
								<rect x="14" y="5" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="5" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="14" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
							</g>
						</svg>
					</span>
				</button>
				<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3" data-kt-menu="true">
					<div class="menu-item px-3">
						<div class="menu-content text-muted pb-2 px-3 fs-7">Actions</div>
					</div>
					<div class="menu-item px-3">
						<a href="#" class="menu-link px-3 app-action" id="btndownloaddatadetailmcu_table"><span class="menu-icon"><i class="bi bi-file-earmark-excel" aria-hidden="true"></i></span><span class="menu-title">Download Excel</span></a>
					</div>
				</div>
			</div>
		</div>
		<div class="card-body py-3">
			<div class="tab-content">
				<div id="tabpaketmcu" class="card-body p-0 tab-pane fade show active" role="tabpanel" aria-labelledby="tabpaketmcu-tab">
					<div class="table-responsive">
						<table class="table align-middle table-row-dashed fs-8 gy-2" id="datapaketmcu_table">
							<thead class="align-middle">
								<tr class="fw-bolder text-muted bg-light">
									<th class="ps-4 rounded-start">#</th>
									<th>NAMA PAKET</th>
									<th>JAN</th>
									<th>FEB</th>
									<th>MAR</th>
									<th>APR</th>
									<th>MEI</th>
									<th>JUN</th>
									<th>JUL</th>
									<th>AUG</th>
									<th>SEP</th>
									<th>OKT</th>
									<th>NOV</th>
									<th>DES</th>	
									<th class="pe-4 rounded-end text-end">TOTAL</th>
								</tr>
							</thead>
							<tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatapaketmcu"></tbody>
							<tfoot id="footerdatapaketmcu"></tfoot>
						</table>
					</div>
				</div>
				<div id="tabprovidermcu" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabprovidermcu-tab">
                    <div class="table-responsive">
                        <table class="table align-middle table-row-dashed fs-8 gy-2" id="dataprovidermcu_table">
                            <thead class="align-middle">
                                <tr class="fw-bolder text-muted bg-light">
                                    <th class="ps-4 rounded-start">#</th>
                                    <th>PROVIDER</th>
                                    <th>JAN</th>
                                    <th>FEB</th>
                                    <th>MAR</th>
                                    <th>APR</th>
                                    <th>MEI</th>
                                    <th>JUN</th>
                                    <th>JUL</th>
                                    <th>AUG</th>
                                    <th>SEP</th>
                                    <th>OKT</th>
                                    <th>NOV</th>
                                    <th>DES</th>
                                    <th class="pe-4 rounded-end text-end">TOTAL</th>
                                </tr>
                            </thead>
                            <tbody data-empty-table class="text-gray-600 fw-bold" id="resultdataprovidermcu"></tbody>
                            <tfoot id="footerdataprovidermcu"></tfoot>
                        </table>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>

<div class="col-12 dashboard-detail">
	<div class="card card-flush">
		<div class="card-header pt-5">
			<h3 class="card-title align-items-start flex-column">
				<span class="card-label fw-bolder fs-3 mb-1">Kunjungan Rawat Inap Per Bulan</span>
				<span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Periode Tanggal Masuk</span>
			</h3>
			<div class="card-toolbar m-0 app-card-toolbar">
				<ul class="nav nav-tabs nav-line-tabs nav-stretch fs-6 border-0 fw-bolder" role="tablist">
					<li class="nav-item" role="presentation">
						<a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabridokter" id="tabridokter-tab" aria-controls="tabridokter" aria-selected="true">Dokter</a>
					</li>
					<li class="nav-item" role="presentation">
						<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabriprovider" id="tabriprovider-tab" aria-controls="tabriprovider" aria-selected="false">Provider</a>
					</li>
				</ul>
				<button type="button" class="btn btn-clean btn-sm btn-icon app-action" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end" aria-label="Aksi dan unduh data">
					<span class="svg-icon svg-icon-3">
						<svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
							<g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
								<rect x="5" y="5" width="5" height="5" rx="1" fill="#000000" />
								<rect x="14" y="5" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="5" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
								<rect x="14" y="14" width="5" height="5" rx="1" fill="#000000" opacity="0.3" />
							</g>
						</svg>
					</span>
				</button>
				<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3" data-kt-menu="true">
					<div class="menu-item px-3">
						<div class="menu-content text-muted pb-2 px-3 fs-7">Actions</div>
					</div>
					<div class="menu-item px-3">
						<a href="#" class="menu-link px-3 app-action" id="btndownloaddatadetailri_table"><span class="menu-icon"><i class="bi bi-file-earmark-excel" aria-hidden="true"></i></span><span class="menu-title">Download Excel</span></a>
					</div>
				</div>
			</div>
		</div>
		<div class="card-body py-3">
			<div class="tab-content">
				<div id="tabridokter" class="card-body p-0 tab-pane fade show active" role="tabpanel" aria-labelledby="tabridokter-tab">
					<div class="table-responsive">
						<table class="table align-middle table-row-dashed fs-8 gy-2" id="datadokterri_table">
							<thead class="align-middle">
								<tr class="fw-bolder text-muted bg-light">
									<th class="ps-4 rounded-start">#</th>
									<th>NAMA DOKTER</th>
									<th>SMF</th>
									<th>JAN</th>
									<th>FEB</th>
									<th>MAR</th>
									<th>APR</th>
									<th>MEI</th>
									<th>JUN</th>
									<th>JUL</th>
									<th>AUG</th>
									<th>SEP</th>
									<th>OKT</th>
									<th>NOV</th>
									<th>DES</th>	
									<th class="pe-4 rounded-end text-end">TOTAL</th>
								</tr>
							</thead>
							<tbody data-empty-table class="text-gray-600 fw-bold" id="resultdataridokter"></tbody>
							<tfoot id="footerdataridokter"></tfoot>
						</table>
					</div>
				</div>
				<div id="tabriprovider" class="card-body p-0 tab-pane fade" role="tabpanel" aria-labelledby="tabriprovider-tab">
					<div class="table-responsive">
						<table class="table align-middle table-row-dashed fs-8 gy-2" id="datariprovider_table">
							<thead class="align-middle">
								<tr class="fw-bolder text-muted bg-light">
									<th class="ps-4 rounded-start">#</th>
									<th>PROVIDER</th>
									<th>JAN</th>
									<th>FEB</th>
									<th>MAR</th>
									<th>APR</th>
									<th>MEI</th>
									<th>JUN</th>
									<th>JUL</th>
									<th>AUG</th>
									<th>SEP</th>
									<th>OKT</th>
									<th>NOV</th>
									<th>DES</th>	
									<th class="pe-4 rounded-end text-end">TOTAL</th>
								</tr>
							</thead>
							<tbody data-empty-table class="text-gray-600 fw-bold" id="resultdatariprovider"></tbody>
							<tfoot id="footerdatariprovider"></tfoot>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</section>
