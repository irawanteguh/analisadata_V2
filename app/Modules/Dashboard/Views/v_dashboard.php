<div class="row">
	<div class="col-xl-8 mb-5">
		<div class="card card-flush">
			<div class="card-header pt-5">
				<h3 class="card-title align-items-start flex-column">
					<span class="card-label fw-bolder fs-3 mb-1">Kunjungan Pasien</span>
					<span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Periode Tanggal Masuk</span>
				</h3>
				<div class="card-toolbar m-0">
					<ul class="nav nav-tabs nav-line-tabs nav-stretch app-tabs fs-6 border-0 fw-bolder" role="tablist">
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabigd">IGD</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabrjall">Rawat Jalan All</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabrj">Rawat Jalan Non Executive</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabexecutive">Rawat Jalan Executive</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabmcu">MCU</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabri">Rawat Inap</a>
						</li>
					</ul>
					<button type="button" class="btn btn-clean btn-sm btn-icon app-action me-n3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
							<div class="menu-content text-muted pb-2 px-3 fs-7 text-uppercase">More Actions</div>
						</div>
						<div class="menu-item px-3">
							<a href="#" class="menu-link px-3" id="btndownloaddatakunjungan_table">Download Excel</a>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body py-3">
				<div class="tab-content">
					<div id="tabigd" class="card-body p-0 tab-pane fade show active" role="tabpanel">
						<div class="card-rounded-bottom" id="grafikkunjunganigd"></div>
					</div>
					<div id="tabrjall" class="card-body p-0 tab-pane fade" role="tabpanel">
						<div class="card-rounded-bottom" id="grafikkunjunganrjall"></div>
					</div>
					<div id="tabrj" class="card-body p-0 tab-pane fade" role="tabpanel">
						<div class="card-rounded-bottom" id="grafikkunjunganrjnonexecutive"></div>
					</div>
					<div id="tabexecutive" class="card-body p-0 tab-pane fade" role="tabpanel">
						<div class="card-rounded-bottom" id="grafikkunjunganexecutive"></div>
					</div>
					<div id="tabmcu" class="card-body p-0 tab-pane fade" role="tabpanel">
						<div class="card-rounded-bottom" id="grafikkunjunganmcu"></div>
					</div>
					<div id="tabri" class="card-body p-0 tab-pane fade" role="tabpanel">
						<div class="card-rounded-bottom" id="grafikkunjunganri"></div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="col-xl-4 mb-5">
		<div class="card card-flush">
			<div class="card-header pt-5">
				<h3 class="card-title align-items-start flex-column">
					<span class="card-label fw-bolder fs-3 mb-1">Kunjungan By Provider</span>
					<span class="text-muted mt-1 fw-bold fs-7">Berdasarkan Provider</span>
				</h3>
				<div class="card-toolbar m-0">
					<ul class="nav nav-tabs nav-line-tabs nav-stretch app-tabs fs-6 border-0 fw-bolder" role="tablist">
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center active" data-bs-toggle="tab" role="tab" href="#tabchartigdprovider">IGD</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabchartrjprovider">Rawat Jalan</a>
						</li>
						<li class="nav-item" role="presentation">
							<a class="nav-link justify-content-center" data-bs-toggle="tab" role="tab" href="#tabchartriprovider">Rawat Inap</a>
						</li>
					</ul>
					<button type="button" class="btn btn-clean btn-sm btn-icon app-action me-n3" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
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
							<div class="menu-content text-muted pb-2 px-3 fs-7 text-uppercase">More Actions</div>
						</div>
						<div class="menu-item px-3">
							<a href="#" class="menu-link px-3" id="btndownloaddatakunjunganprovider_table">Download Excel</a>
						</div>
					</div>
				</div>
			</div>
			<div class="card-body py-3">
				<div class="tab-content">
					<div id="tabchartigdprovider" class="card-body p-0 tab-pane fade show active" role="tabpanel">
						<div class="card-rounded-bottom" id="grafikkunjunganigdprovider"></div>
					</div>
					<div id="tabchartrjprovider" class="card-body p-0 tab-pane fade" role="tabpanel">
						<div class="card-rounded-bottom" id="grafikkunjunganrjprovider"></div>
					</div>
					<div id="tabchartriprovider" class="card-body p-0 tab-pane fade" role="tabpanel">
						<div class="card-rounded-bottom" id="grafikkunjunganriprovider"></div>
					</div>
				</div>
			</div>
		</div>
	</div> 
</div>