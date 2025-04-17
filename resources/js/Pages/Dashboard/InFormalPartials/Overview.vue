<template>
	<transition name="fade" mode="out-in">
		<div class="row">
			<div class="col-md-12 mb-2">
				<VueElementLoading
					:active="loading"
					spinner="line-scale"
					color="var(--primary)"
				/>
				<h3 class="text-dark">
					Ogun State Technical Vocational Education Board
				</h3>

				<div class="row">
					<div class="col-md-4 mb-3">
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left"
							style="
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div class="widget-content-left">
										<h5
											style="
												color: #495057;
												font-size: 1.1rem;
												margin-bottom: 0.5rem;
											"
										>
											Technical Schools
										</h5>
									</div>
									<div
										class="text-dark mb-1"
										style="
											font-size: 1.5rem;
											font-weight: bold;
										"
									>
										<b>{{
											technical_analytic
												?.technical_schools
												?.total_technical || 0
										}}</b>
									</div>
									<!-- public -->
									<div
										style="
											display: flex;
											align-items: center;
										"
									>
										<span
											style="
												width: 80px;
												display: inline-block;
												margin-right: 10px;
												font-size: 1.1rem;
												color: #495057;
											"
											>Public:</span
										>
										<div
											class="progress-container"
											style="
												background-color: #eee;
												border-radius: 5px;
												overflow: hidden;
												height: 10px;
												width: 220px;
											"
										>
											<div
												class="progress-bar primary"
												:style="{
													width: `${technical_analytic?.technical_schools?.public_percentage}%`,
													backgroundColor: '#007bff',
													color: 'white',
													height: '10px',
													display: 'flex',
													alignItems: 'center',
													justifyContent: 'center',
													fontSize: '0.8rem',
												}"
											>
												{{
													technical_analytic
														?.technical_schools
														?.public_percentage
												}}%
											</div>
										</div>
									</div>
									<!-- aprivate -->
									<div
										style="
											display: flex;
											align-items: center;
										"
									>
										<span
											style="
												width: 80px;
												display: inline-block;
												margin-right: 10px;
												font-size: 1.1rem;
												color: #495057;
											"
											>APrivate:</span
										>
										<div
											class="progress-container"
											style="
												background-color: #eee;
												border-radius: 5px;
												overflow: hidden;
												height: 10px;
												width: 220px;
											"
										>
											<div
												class="progress-bar success"
												:style="{
													width: `${technical_analytic?.technical_schools?.aprivate_percentage}%`,
													backgroundColor: '#28a745',
													color: 'white',
													height: '10px',
													display: 'flex',
													alignItems: 'center',
													justifyContent: 'center',
													fontSize: '0.8rem',
												}"
											>
												{{
													technical_analytic
														?.technical_schools
														?.aprivate_percentage
												}}%
											</div>
										</div>
									</div>
									<!-- uprivate -->
									<div
										style="
											display: flex;
											align-items: center;
										"
									>
										<span
											style="
												width: 80px;
												display: inline-block;
												margin-right: 10px;
												font-size: 1.1rem;
												color: #495057;
											"
											>UPrivate:</span
										>
										<div
											class="progress-container"
											style="
												background-color: #eee;
												border-radius: 5px;
												overflow: hidden;
												height: 10px;
												width: 220px;
											"
										>
											<div
												class="progress-bar success"
												:style="{
													width: `${technical_analytic?.technical_schools?.uprivate_percentage}%`,
													backgroundColor: '#28a745',
													color: 'white',
													height: '10px',
													display: 'flex',
													alignItems: 'center',
													justifyContent: 'center',
													fontSize: '0.8rem',
												}"
											>
												{{
													technical_analytic
														?.technical_schools
														?.uprivate_percentage
												}}%
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4 mb-3">
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left"
							style="
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div class="widget-content-left">
										<h5
											style="
												color: #495057;
												font-size: 1.1rem;
												margin-bottom: 0.5rem;
											"
										>
											Vocational Schools
										</h5>
									</div>
									<div
										class="text-dark mb-1"
										style="
											font-size: 1.5rem;
											font-weight: bold;
										"
									>
										<b>18</b>
									</div>
									<!-- public -->
									<div
										style="
											display: flex;
											align-items: center;
										"
									>
										<span
											style="
												width: 80px;
												display: inline-block;
												margin-right: 10px;
												font-size: 1.1rem;
												color: #495057;
											"
											>Public:</span
										>
										<div
											class="progress-container"
											style="
												background-color: #eee;
												border-radius: 5px;
												overflow: hidden;
												height: 10px;
												width: 220px;
											"
										>
											<div
												class="progress-bar primary"
												:style="{
													width: `${technical_analytic?.technical_schools?.public_percentage}%`,
													backgroundColor: '#007bff',
													color: 'white',
													height: '10px',
													display: 'flex',
													alignItems: 'center',
													justifyContent: 'center',
													fontSize: '0.8rem',
												}"
											>
												{{
													technical_analytic
														?.technical_schools
														?.public_percentage
												}}%
											</div>
										</div>
									</div>
									<!-- aprivate -->
									<div
										style="
											display: flex;
											align-items: center;
										"
									>
										<span
											style="
												width: 80px;
												display: inline-block;
												margin-right: 10px;
												font-size: 1.1rem;
												color: #495057;
											"
											>APrivate:</span
										>
										<div
											class="progress-container"
											style="
												background-color: #eee;
												border-radius: 5px;
												overflow: hidden;
												height: 10px;
												width: 220px;
											"
										>
											<div
												class="progress-bar success"
												:style="{
													width: `${technical_analytic?.technical_schools?.aprivate_percentage}%`,
													backgroundColor: '#28a745',
													color: 'white',
													height: '10px',
													display: 'flex',
													alignItems: 'center',
													justifyContent: 'center',
													fontSize: '0.8rem',
												}"
											>
												{{
													technical_analytic
														?.technical_schools
														?.aprivate_percentage
												}}%
											</div>
										</div>
									</div>
									<!-- uprivate -->
									<div
										style="
											display: flex;
											align-items: center;
										"
									>
										<span
											style="
												width: 80px;
												display: inline-block;
												margin-right: 10px;
												font-size: 1.1rem;
												color: #495057;
											"
											>UPrivate:</span
										>
										<div
											class="progress-container"
											style="
												background-color: #eee;
												border-radius: 5px;
												overflow: hidden;
												height: 10px;
												width: 220px;
											"
										>
											<div
												class="progress-bar success"
												:style="{
													width: `${technical_analytic?.technical_schools?.uprivate_percentage}%`,
													backgroundColor: '#28a745',
													color: 'white',
													height: '10px',
													display: 'flex',
													alignItems: 'center',
													justifyContent: 'center',
													fontSize: '0.8rem',
												}"
											>
												{{
													technical_analytic
														?.technical_schools
														?.uprivate_percentage
												}}%
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4 mb-3">
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left"
							style="
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div class="widget-content-left">
										<h5
											style="
												color: #495057;
												font-size: 1.1rem;
												margin-bottom: 0.5rem;
											"
										>
											Instructors
										</h5>
									</div>
									<div
										class="text-dark mb-1"
										style="
											font-size: 1.5rem;
											font-weight: bold;
										"
									>
										<b>18</b>
									</div>
									<!-- public -->
									<div
										style="
											display: flex;
											align-items: center;
										"
									>
										<span
											style="
												width: 80px;
												display: inline-block;
												margin-right: 10px;
												font-size: 1.1rem;
												color: #495057;
											"
											>Public:</span
										>
										<div
											class="progress-container"
											style="
												background-color: #eee;
												border-radius: 5px;
												overflow: hidden;
												height: 10px;
												width: 220px;
											"
										>
											<div
												class="progress-bar primary"
												:style="{
													width: `${technical_analytic?.technical_schools?.public_percentage}%`,
													backgroundColor: '#007bff',
													color: 'white',
													height: '10px',
													display: 'flex',
													alignItems: 'center',
													justifyContent: 'center',
													fontSize: '0.8rem',
												}"
											>
												{{
													technical_analytic
														?.technical_schools
														?.public_percentage
												}}%
											</div>
										</div>
									</div>
									<!-- aprivate -->
									<div
										style="
											display: flex;
											align-items: center;
										"
									>
										<span
											style="
												width: 80px;
												display: inline-block;
												margin-right: 10px;
												font-size: 1.1rem;
												color: #495057;
											"
											>APrivate:</span
										>
										<div
											class="progress-container"
											style="
												background-color: #eee;
												border-radius: 5px;
												overflow: hidden;
												height: 10px;
												width: 220px;
											"
										>
											<div
												class="progress-bar success"
												:style="{
													width: `${technical_analytic?.technical_schools?.aprivate_percentage}%`,
													backgroundColor: '#28a745',
													color: 'white',
													height: '10px',
													display: 'flex',
													alignItems: 'center',
													justifyContent: 'center',
													fontSize: '0.8rem',
												}"
											>
												{{
													technical_analytic
														?.technical_schools
														?.aprivate_percentage
												}}%
											</div>
										</div>
									</div>
									<!-- uprivate -->
									<div
										style="
											display: flex;
											align-items: center;
										"
									>
										<span
											style="
												width: 80px;
												display: inline-block;
												margin-right: 10px;
												font-size: 1.1rem;
												color: #495057;
											"
											>UPrivate:</span
										>
										<div
											class="progress-container"
											style="
												background-color: #eee;
												border-radius: 5px;
												overflow: hidden;
												height: 10px;
												width: 220px;
											"
										>
											<div
												class="progress-bar success"
												:style="{
													width: `${technical_analytic?.technical_schools?.uprivate_percentage}%`,
													backgroundColor: '#28a745',
													color: 'white',
													height: '10px',
													display: 'flex',
													alignItems: 'center',
													justifyContent: 'center',
													fontSize: '0.8rem',
												}"
											>
												{{
													technical_analytic
														?.technical_schools
														?.uprivate_percentage
												}}%
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4 mb-3">
						<div
							style="
								background-color: #fff;
								border: 1px solid #ddd;
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
								border-radius: 4px;
							"
						>
							<div style="padding: 16px">
								<div
									style="
										display: flex;
										justify-content: space-between;
										align-items: center;
										margin-bottom: 12px;
									"
								>
									<h5
										style="
											color: #333;
											font-size: 1.2rem;
											margin: 0;
										"
									>
										Technical Learners
									</h5>
									<svg
										xmlns="http://www.w3.org/2000/svg"
										width="24"
										height="24"
										viewBox="0 0 24 24"
										fill="none"
										stroke="#777"
										stroke-width="2"
										stroke-linecap="round"
										stroke-linejoin="round"
									>
										<path
											d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
										></path>
										<circle cx="9" cy="7" r="4"></circle>
										<path
											d="M23 21v-2a4 4 0 0 0-3-3.87"
										></path>
										<path
											d="M16 3.13a4 4 0 0 1 0 7.75"
										></path>
									</svg>
								</div>
								<div style="margin-bottom: 8px">
									<h6
										style="
											color: #777;
											font-size: 0.9rem;
											margin: 0;
										"
									>
										Enrolled
									</h6>
									<p
										style="
											color: #333;
											font-size: 1.8rem;
											font-weight: bold;
											margin: 0;
										"
									>
										{{
											technical_analytic
												?.technical_learners?.enrolled
										}}
									</p>
								</div>
								<div>
									<h6
										style="
											color: #777;
											font-size: 0.9rem;
											margin-bottom: 4px;
										"
									>
										Graduated :
									</h6>
									<div
										style="
											background-color: #eee;
											border-radius: 4px;
											overflow: hidden;
											height: 10px;
										"
									>
										<div
											:style="{
												backgroundColor: '#a87838',
												height: '100%',
												width: `${technical_analytic?.technical_learners?.percentage}%`,
											}"
										></div>
									</div>
									<div
										style="
											display: flex;
											justify-content: space-between;
											align-items: center;
											margin-top: 4px;
										"
									>
										<p
											style="
												color: #777;
												font-size: 0.8rem;
												margin: 0;
											"
										>
											{{
												technical_analytic
													?.technical_learners
													?.graduated
											}}
											graduated out of
											{{
												technical_analytic
													?.technical_learners
													?.enrolled
											}}
											enrolled
										</p>
										<b
											style="
												color: #28a745;
												font-size: 0.9rem;
											"
											>{{
												technical_analytic
													?.technical_learners
													?.percentage
											}}%</b
										>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-4 mb-3">
						<div
							style="
								background-color: #fff;
								border: 1px solid #ddd;
								border-radius: 4px;
								box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div style="padding: 16px">
								<div
									style="
										display: flex;
										justify-content: space-between;
										align-items: center;
										margin-bottom: 12px;
									"
								>
									<h5
										style="
											color: #333;
											font-size: 1.2rem;
											margin: 0;
										"
									>
										Vocational Learners
									</h5>
									<svg
										xmlns="http://www.w3.org/2000/svg"
										width="24"
										height="24"
										viewBox="0 0 24 24"
										fill="none"
										stroke="#777"
										stroke-width="2"
										stroke-linecap="round"
										stroke-linejoin="round"
									>
										<path
											d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
										></path>
										<circle cx="9" cy="7" r="4"></circle>
										<path
											d="M23 21v-2a4 4 0 0 0-3-3.87"
										></path>
										<path
											d="M16 3.13a4 4 0 0 1 0 7.75"
										></path>
									</svg>
								</div>
								<div style="margin-bottom: 8px">
									<h6
										style="
											color: #777;
											font-size: 0.9rem;
											margin: 0;
										"
									>
										Enrolled
									</h6>
									<p
										style="
											color: #333;
											font-size: 1.8rem;
											font-weight: bold;
											margin: 0;
										"
									>
										5550
									</p>
								</div>
								<div>
									<h6
										style="
											color: #777;
											font-size: 0.9rem;
											margin-bottom: 4px;
										"
									>
										Graduated :
									</h6>
									<div
										style="
											background-color: #eee;
											border-radius: 4px;
											overflow: hidden;
											height: 10px;
										"
									>
										<div
											style="
												background-color: #a87838;
												height: 100%;
												width: 60%;
											"
										></div>
									</div>
									<div
										style="
											display: flex;
											justify-content: space-between;
											align-items: center;
											margin-top: 4px;
										"
									>
										<p
											style="
												color: #777;
												font-size: 0.8rem;
												margin: 0;
											"
										>
											3330 graduated out of 5550 enrolled
										</p>
										<b
											style="
												color: #28a745;
												font-size: 0.9rem;
											"
											>60%</b
										>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div
						class="col-md-4 mb-3"
						style="
							display: flex !important;
							align-items: center !important;
						"
					>
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left h-80"
							style="
								background-color: #fff;
								border: 1px solid #ddd;
								border-radius: 4px;
								box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div
										style="
											display: flex;
											justify-content: space-between;
											align-items: center;
											margin-bottom: 12px;
										"
									>
										<h5
											style="
												color: #333;
												font-size: 1.2rem;
												margin: 0;
											"
										>
											Graduate Engagement
										</h5>
										<svg
											xmlns="http://www.w3.org/2000/svg"
											width="24"
											height="24"
											viewBox="0 0 24 24"
											fill="none"
											stroke="#777"
											stroke-width="2"
											stroke-linecap="round"
											stroke-linejoin="round"
										>
											<path
												d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
											></path>
											<circle
												cx="9"
												cy="7"
												r="4"
											></circle>
											<path
												d="M23 21v-2a4 4 0 0 0-3-3.87"
											></path>
											<path
												d="M16 3.13a4 4 0 0 1 0 7.75"
											></path>
										</svg>
									</div>
								</div>
								<div
									class="text-dark mb-1 mt-4"
									style="font-size: 1.5rem; font-weight: bold"
								>
									<b>1205</b>
								</div>
								<div
									class="progress mb-4 mt-4"
									style="height: 16px"
								>
									<div
										class="progress-bar bg-primary"
										role="progressbar"
										style="width: 44.44%; font-size: 10px"
										aria-valuenow="8"
										aria-valuemin="0"
										aria-valuemax="18"
									>
										Employed: 666
									</div>
									<div
										class="progress-bar bg-success"
										role="progressbar"
										style="width: 55.56%; font-size: 10px"
										aria-valuenow="10"
										aria-valuemin="0"
										aria-valuemax="18"
									>
										Self Employed: 02
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<h3 class="text-dark mt-4">Ogun State Skills Qualification</h3>
				<div class="row align-items-stretch">
					<div class="col-md-4 mb-3">
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left h-80"
							style="
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div class="widget-content-left">
										<h5
											style="
												color: #495057;
												font-size: 1rem;
												margin-bottom: 0.5rem;
											"
										>
											Approved Training Centres
										</h5>
									</div>
									<div
										class="text-dark mb-1"
										style="
											font-size: 1.8rem;
											font-weight: bold;
										"
									>
										<b>{{
											report_analytics &&
											report_analytics?.approved_center
										}}</b>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-4 mb-3">
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left h-80"
							style="
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div class="widget-content-left">
										<h5
											style="
												color: #495057;
												font-size: 1rem;
												margin-bottom: 0.5rem;
											"
										>
											Available Qualifications
										</h5>
									</div>
									<div
										class="text-dark mb-1"
										style="
											font-size: 1.8rem;
											font-weight: bold;
										"
									>
										<b>{{
											report_analytics &&
											report_analytics?.qualifications
										}}</b>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-4 mb-3">
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left h-80"
							style="
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div class="widget-content-left">
										<h5
											style="
												color: #495057;
												font-size: 1rem;
												margin-bottom: 0.5rem;
											"
										>
											Certification Issues
										</h5>
									</div>
									<div
										class="text-dark mb-1"
										style="
											font-size: 1.8rem;
											font-weight: bold;
											margin-bottom: 8px;
										"
									>
										<b>
											{{
												report_analytics &&
												report_analytics?.certificate_issued
											}}
										</b>
									</div>
									<div
										class="progress"
										style="
											height: 14px;
											border-radius: 4px;
											overflow: hidden;
										"
									>
										<div
											class="progress-bar bg-primary"
											role="progressbar"
											:style="{
												width: `${report_analytics?.certificateData?.male_percentage}%`,
												fontSize: '0.7rem',
												textAlign: 'left',
												paddingLeft: '5px',
											}"
											:aria-valuenow="
												report_analytics
													?.certificateData
													?.male_count
											"
											:aria-valuemin="0"
											:aria-valuemax="
												report_analytics
													?.certificateData
													?.total_generated
											"
										>
											Male:
											{{
												report_analytics
													?.certificateData
													?.male_count
											}}
										</div>
										<div
											class="progress-bar bg-success"
											role="progressbar"
											:style="{
												width: `${report_analytics?.certificateData?.female_percentage}%`,
												fontSize: '0.7rem',
												textAlign: 'left',
												paddingLeft: '5px',
											}"
											:aria-valuenow="
												report_analytics
													?.certificateData
													?.female_count
											"
											:aria-valuemin="0"
											:aria-valuemax="
												report_analytics
													?.certificateData
													?.total_generated
											"
										>
											Female:
											{{
												report_analytics
													?.certificateData
													?.female_count
											}}
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<h3 class="text-dark mt-4">Ogun State Skills Fund</h3>
				<div class="row align-items-stretch">
					<div class="col-md-4 mb-3">
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left h-80"
							style="
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div
										class="widget-content-left"
										style="
											display: flex;
											justify-content: space-between;
											align-items: center;
										"
									>
										<h5
											style="
												color: #495057;
												font-size: 1rem;
												margin-bottom: 0;
											"
										>
											Funded Training Centres
										</h5>
										<svg
											xmlns="http://www.w3.org/2000/svg"
											width="20"
											height="20"
											viewBox="0 0 24 24"
											fill="none"
											stroke="#777"
											stroke-width="2"
											stroke-linecap="round"
											stroke-linejoin="round"
										>
											<rect
												x="3"
												y="3"
												width="18"
												height="18"
												rx="2"
												ry="2"
											></rect>
											<line
												x1="9"
												y1="3"
												x2="9"
												y2="21"
											></line>
											<line
												x1="21"
												y1="3"
												x2="21"
												y2="21"
											></line>
											<line
												x1="3"
												y1="9"
												x2="21"
												y2="9"
											></line>
										</svg>
									</div>
									<div
										class="text-dark mb-1"
										style="
											font-size: 1.8rem;
											font-weight: bold;
										"
									>
										<b>{{
											report_analytics.funded_training_centres ||
											53
										}}</b>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-4 mb-3">
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left h-80"
							style="
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div
										class="widget-content-left"
										style="
											display: flex;
											justify-content: space-between;
											align-items: center;
										"
									>
										<h5
											style="
												color: #495057;
												font-size: 1rem;
												margin-bottom: 0;
											"
										>
											Successfully Trained
										</h5>
										<svg
											xmlns="http://www.w3.org/2000/svg"
											width="20"
											height="20"
											viewBox="0 0 24 24"
											fill="none"
											stroke="#777"
											stroke-width="2"
											stroke-linecap="round"
											stroke-linejoin="round"
										>
											<path
												d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
											></path>
											<circle
												cx="9"
												cy="7"
												r="4"
											></circle>
											<path
												d="M23 21v-2a4 4 0 0 0-3-3.87"
											></path>
											<path
												d="M16 3.13a4 4 0 0 1 0 7.75"
											></path>
										</svg>
									</div>
									<div
										class="text-dark mb-1"
										style="
											font-size: 1.8rem;
											font-weight: bold;
										"
									>
										<b>{{
											report_analytics2.successfully_trained ||
											3105
										}}</b>
									</div>
									<div
										class="progress mb-2"
										style="
											height: 14px;
											border-radius: 4px;
											overflow: hidden;
										"
									>
										<div
											class="progress-bar bg-primary"
											role="progressbar"
											style="
												width: 76.95%;
												font-size: 0.7rem;
												text-align: left;
												padding-left: 5px;
											"
											aria-valuenow="207"
											aria-valuemin="0"
											aria-valuemax="269"
										>
											Male: 207
										</div>
										<div
											class="progress-bar bg-success"
											role="progressbar"
											style="
												width: 23.05%;
												font-size: 0.7rem;
												text-align: left;
												padding-left: 5px;
											"
											aria-valuenow="62"
											aria-valuemin="0"
											aria-valuemax="269"
										>
											Female: 62
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="col-md-4 mb-3">
						<div
							class="card card-body border-success card-shadow mb-3 widget-chart text-left h-80"
							style="
								border: 1px solid #28a745;
								box-shadow: 0 0.25rem 0.5rem rgba(0, 0, 0, 0.15);
							"
						>
							<div class="widget-content p-0 w-100">
								<div class="widget-content-outer">
									<div
										class="widget-content-left"
										style="
											display: flex;
											justify-content: space-between;
											align-items: center;
										"
									>
										<h5
											style="
												color: #495057;
												font-size: 1rem;
												margin-bottom: 0;
											"
										>
											Current Trainees
										</h5>
										<svg
											xmlns="http://www.w3.org/2000/svg"
											width="20"
											height="20"
											viewBox="0 0 24 24"
											fill="none"
											stroke="#777"
											stroke-width="2"
											stroke-linecap="round"
											stroke-linejoin="round"
										>
											<path
												d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"
											></path>
											<circle
												cx="9"
												cy="7"
												r="4"
											></circle>
											<path
												d="M23 21v-2a4 4 0 0 0-3-3.87"
											></path>
											<path
												d="M16 3.13a4 4 0 0 1 0 7.75"
											></path>
										</svg>
									</div>
									<div
										class="text-dark mb-1"
										style="
											font-size: 1.8rem;
											font-weight: bold;
										"
									>
										<b>{{
											report_analytics2.current_trainees ||
											1012
										}}</b>
									</div>
									<div
										class="progress mb-2"
										style="
											height: 14px;
											border-radius: 4px;
											overflow: hidden;
										"
									>
										<div
											class="progress-bar bg-primary"
											role="progressbar"
											style="
												width: 60.08%;
												font-size: 0.7rem;
												text-align: left;
												padding-left: 5px;
											"
											aria-valuenow="607"
											aria-valuemin="0"
											aria-valuemax="1012"
										>
											Male: 607
										</div>
										<div
											class="progress-bar bg-success"
											role="progressbar"
											style="
												width: 39.92%;
												font-size: 0.7rem;
												text-align: left;
												padding-left: 5px;
											"
											aria-valuenow="405"
											aria-valuemin="0"
											aria-valuemax="1012"
										>
											Female: 405
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</transition>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
	components: {
		VueElementLoading,
	},
	data: () => ({
		report_analytics: [],
		technical_analytic: [],
		report_analytics2: [],
		loading: false,
	}),

	methods: {
		stateReportAnalytic() {
			this.loading = true;
			axios
				.post(
					route(
						"ogsq.analytics.overview.skill_qualification_analytic"
					)
				)
				.then((res) => {
					this.report_analytics = res.data.data;
				})
				.catch((err) => {})
				.finally(() => {
					this.loading = false;
				});
		},
		technicalAnalytic() {
			this.loading = true;
			axios
				.post(
					route(
						"ogsq.analytics.overview.technical_education_analytic"
					)
				)
				.then((res) => {
					this.technical_analytic = res.data.data;
					console.log(this.technical_analytic, 7363);
				})
				.catch((err) => {})
				.finally(() => {
					this.loading = false;
				});
		},
	},
	mounted() {
		this.stateReportAnalytic();
		this.technicalAnalytic();
	},
};
</script>

<style>
.widget-chart {
	padding: 1em !important;
	font-size: large;
}
.card-shadow {
	box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
.fsize-2 {
	font-size: 2rem;
}
</style>
