<!DOCTYPE html>
<html lang="id">
	<head>
		<?php require __DIR__ . '/head.php'; ?>
		<?php
		ob_start();
		require __DIR__ . '/toolbar.php';
		$templateToolbar = ob_get_clean();
		$hasToolbar = trim($templateToolbar) !== '';
		?>
	</head>
	<body id="kt_body" class="analisa-admin-layout header-fixed header-tablet-and-mobile-fixed aside-enabled aside-fixed<?= $hasToolbar ? ' toolbar-enabled toolbar-fixed toolbar-tablet-and-mobile-fixed' : '' ?>" style="--kt-toolbar-height:<?= $hasToolbar ? '55px' : '0px' ?>;--kt-toolbar-height-tablet-and-mobile:<?= $hasToolbar ? '55px' : '0px' ?>">
		<div class="d-flex flex-column flex-root">
			<div class="page d-flex flex-row flex-column-fluid">
				<div id="kt_aside" class="aside aside-light aside-hoverable" data-kt-drawer="true" data-kt-drawer-name="aside" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="{default:'200px', '300px': '250px'}" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_aside_mobile_toggle">
					<?php require __DIR__ . '/aside-logo.php'; ?>
					<?php require __DIR__ . '/aside-menu.php'; ?>
					<?php // require __DIR__ . '/aside-footer.php'; ?>
				</div>
				<div class="wrapper d-flex flex-column flex-row-fluid" id="kt_wrapper">
					<?php require __DIR__ . '/header.php'; ?>
					<div class="content d-flex flex-column flex-column-fluid" id="kt_content">
						<?= $templateToolbar ?>
						<div class="post d-flex flex-column-fluid" id="kt_post">
							<div id="kt_content_container" class="container-fluid fs-8">
								<?= $contents ?>
							</div>
						</div>
					</div>
					<?php require __DIR__ . '/footer.php'; ?>
				</div>
			</div>
		</div>
		<?php require __DIR__ . '/drawer.php'; ?>
		<?php // require __DIR__ . '/toggle.php'; ?>
		<?php // require __DIR__ . '/toggle-body.php'; ?>
		<?php require __DIR__ . '/modal.php'; ?>
		<?php require __DIR__ . '/scrolltop.php'; ?>
		<?php require __DIR__ . '/script.php'; ?>
	</body>
</html>
