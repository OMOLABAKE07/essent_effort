<template>
	<div>
		<div class="card" style="box-shadow: none;">
			<div class="card-body">
				<div class="l-progress pt-2">
					<h3 class="font-weight-bolder py-md-4 mb-md-2">Learning Leaderboard</h3>
					<div class="card pb-md-3">
						<div class="awards">
							<!-- <div class="student-image">
										<img src="/images/student-image.png" alt="" class="rounded-circle">
									</div> -->
							<div class="text-center">
								<h2 class="top-learner pt-md-3">June Top Learner</h2>
								<div class="mt-md-4 name-holder">
									<div>
										<h4>Adewunmi Ifeoluwa</h4>
										<h6>Ijebu-Ode Grammar school</h6>
									</div>
									<div class="d-flex record">
										<div>
											<span>700</span>
											<h6 class="point-time">Point</h6>
										</div>
										<div>
											<span>30mins</span>
											<h6 class="point-time">Time</h6>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="mt-md-3" style="overflow-x: hidden;">
							<table class="table table-responsive table-scrolled">
								<thead>
									<tr>
										<th width="5%" class="table-head">Ranking</th>
										<th width="40%" class="table-head">Name</th>
										<th width="15%" class="table-head">Class</th>
										<th width="20%" class="table-head">Time</th>
										<th width="20%" class="table-head">Point</th>
									</tr>
								</thead>
								<tbody>
									<tr class="columns">
										<td class="text-center">1</td>
										<td>Falade Joy</td>
										<td>SS1</td>
										<td>20 MINS</td>
										<td>800</td>
									</tr>
									<tr class="columns">
										<td class="text-center">2</td>
										<td>Falade Joy</td>
										<td>SS1</td>
										<td>20 MINS</td>
										<td>800</td>
									</tr>
									<tr class="columns">
										<td class="text-center">3</td>
										<td>Falade Joy</td>
										<td>SS1</td>
										<td>20 MINS</td>
										<td>800</td>
									</tr>
									<tr class="columns">
										<td class="text-center">4</td>
										<td>Falade Joy</td>
										<td>SS1</td>
										<td>20 MINS</td>
										<td>800</td>
									</tr>
									<tr class="columns">
										<td class="text-center">5</td>
										<td>Falade Joy</td>
										<td>SS1</td>
										<td>20 MINS</td>
										<td>800</td>
									</tr>
								</tbody>
							</table>
							<div class="row">
								<div class="col-6"></div>
								<div class="col-md-5 col-sm-12">
									<button type="button" class="btn view-button btn-block d-sm-block d-md-inline-block"
										@click="showModal = true">
										View Leaderboard
									</button>
									<!-- Modal -->
									<div v-if="showModal" class="modal fade show mt-lg-5 pt-md-3 px-md-3" tabindex="-1"
										role="dialog" style="display: block; background: rgba(0, 0, 0, 0.5);">
										<div class="modal-dialog modal-lg" role="document"
											style="background-color: #f5f3f4;">
											<div class="modal-content px-2" style="background-color: #f5f3f4;">
												<div class="card">
													<div class="mb-md-2 monthly-top">
														<h1 class=" pt-md-3">June Top Learner</h1>
														<div class="mt-md-4">
															<div class="row">
																<div class="col-md-3"></div>
																<div class="col-md-4">
																	<div>
																		<h4 class="font-weight-bolder">Seun OmoiyaGhana
																		</h4>
																		<h6>Ijebu-Ode Grammar school</h6>
																		<h5>SSS 3</h5>
																		<div class="d-flex">
																			<div>
																				<span>700</span>
																				<h6 class="point-time">Point</h6>
																			</div>
																			<div>
																				<span>30mins</span>
																				<h6 class="point-time">Time</h6>
																			</div>
																		</div>
																	</div>
																</div>
																<div class="col-md-5"></div>
															</div>
														</div>
													</div>
												</div>
												<div style="background-color: #dcdcdc;" class="p-3 mt-3">
													<div class="card p-md-3">
														<div class="row">
															<div class="col-md-4">
																<div class="input-group">
																	<div class="input-group-prepend">
																		<span class="input-group-text">Session</span>
																	</div>
																	<select class="form-control custom-select">
																		<option value="">2023/2024</option>
																		<option>
																		</option>
																	</select>
																</div>
															</div>
															<div class="col-md-4">
																<div class="input-group">
																	<div class="input-group-prepend">
																		<span class="input-group-text">Month</span>
																	</div>
																	<select class="form-control custom-select">
																		<option value="">January</option>
																		<option>
																		</option>
																	</select>
																</div>
															</div>
															<div class="col-md-4">
																<div class="input-group">
																	<div class="input-group-prepend">
																		<span class="input-group-text">Week</span>
																	</div>
																	<select class="form-control custom-select">
																		<option value="">Week One</option>
																		<option>
																		</option>
																	</select>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div>
													<div class="row my-4">
														<div class="col-md-4">
															<div class="card special-cards p-2"
																style="background-color: #e2f1ea;">
																<div class="row">
																	<div class="col-md-4">
																		<img src="" alt="">
																	</div>
																	<div class="col-md-4">
																		<div class="award-badge">

																		</div>
																	</div>
																	<div class="col-md-4 font-weight-bolder">
																		SS2
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-11">
																		<div>
																			<h3 class="name-crd">
																				Odukoya Oluwanibe
																			</h3>
																			<h5 class="sch-crd">
																				Ijebu-Ode Grammar School
																			</h5>
																		</div>
																	</div>
																	<div class="col-md-1"></div>
																</div>
																<hr style="color: #abbfa7;">
																<div>
																	<div class="row">
																		<div class="col-md-4">
																			<p class="font-weight-bolder">
																				Time
																			</p>
																			<p>
																				32Mins
																			</p>
																		</div>
																		<div class="col-md-4"></div>
																		<div class="col-md-4">
																			<p class="font-weight-bolder">
																				Point
																			</p>
																			<p>
																				597
																			</p>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-md-4">
															<div class="card special-cards p-2"
																style="background-color: #d7e3bf">
																<div class="row">
																	<div class="col-md-4">
																		<img src="" alt="">
																	</div>
																	<div class="col-md-4">
																		<div class="award-badge">

																		</div>
																	</div>
																	<div class="col-md-4 font-weight-bolder">
																		SS2
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-11">
																		<div>
																			<h3 class="name-crd">
																				Odukoya Oluwanibe
																			</h3>
																			<h5 class="sch-crd">
																				Ijebu-Ode Grammar School
																			</h5>
																		</div>
																	</div>
																	<div class="col-md-1"></div>
																</div>
																<hr style="color: #abbfa7;">
																<div>
																	<div class="row">
																		<div class="col-md-4">
																			<p class="font-weight-bolder">
																				Time
																			</p>
																			<p>
																				32Mins
																			</p>
																		</div>
																		<div class="col-md-4"></div>
																		<div class="col-md-4">
																			<p class="font-weight-bolder">
																				Point
																			</p>
																			<p>
																				597
																			</p>
																		</div>
																	</div>
																</div>
															</div>
														</div>
														<div class="col-md-4">
															<div class="card special-cards p-2"
																style="background-color: #cfcdce;">
																<div class="row">
																	<div class="col-md-4">
																		<img src="" alt="">
																	</div>
																	<div class="col-md-4">
																		<div class="award-badge">

																		</div>
																	</div>
																	<div class="col-md-4 font-weight-bolder">
																		SS2
																	</div>
																</div>
																<div class="row">
																	<div class="col-md-11">
																		<div>
																			<h3 class="name-crd">
																				Odukoya Oluwanibe
																			</h3>
																			<h5 class="sch-crd">
																				Ijebu-Ode Grammar School
																			</h5>
																		</div>
																	</div>
																	<div class="col-md-1"></div>
																</div>
																<hr style="color: #abbfa7;">
																<div>
																	<div class="row">
																		<div class="col-md-4">
																			<p class="font-weight-bolder">
																				Time
																			</p>
																			<p>
																				32Mins
																			</p>
																		</div>
																		<div class="col-md-4"></div>
																		<div class="col-md-4">
																			<p class="font-weight-bolder">
																				Point
																			</p>
																			<p>
																				597
																			</p>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>

												</div>
												<div class="row">
													<div class="col-md-3">
														<div class="form-group has-search"
															style="background-color: white;">
															<span class="fa fa-search form-control-feedback"></span>
															<input type="search" class="form-control"
																placeholder="Search by Name">
														</div>

													</div>
													<div class="col-md-9"></div>
												</div>
												<table class="table table-responsive table-striped">
													<thead>
														<tr>
															<th style="width: 10%;">#</th>
															<th style="width: 30%;">Name</th>
															<th style="width: 30%;">School</th>
															<th style="width: 10%;">Class</th>
															<th style="width: 5%;">Point</th>
															<th style="width: 15%;">Time</th>
														</tr>
													</thead>
													<tbody>
														<tr style="border: 1px solid #c9d3b1 ;">
															<td>1</td>
															<td>Odetola Iyanu</td>
															<td>Ijebu-Ode Grammar school</td>
															<td>SS2</td>
															<td>590</td>
															<td>36 Mininutes</td>
														</tr>
														<tr style="border: 1px solid #c9d3b1;">
															<td>2</td>
															<td>Adewunmi esther</td>
															<td>Ijebu-Ode Grammar school</td>
															<td>SS3</td>
															<td>700</td>
															<td>30 Mininutes</td>
														</tr>
														<tr style="border: 1px solid #c9d3b1;">
															<td>3</td>
															<td>Agboola Joseph</td>
															<td>Ijebu-Ode Grammar school</td>
															<td>SS1</td>
															<td>586</td>
															<td>40 Mininutes</td>
														</tr>
														<tr style="border: 1px solid #c9d3b1;">
															<td>4</td>
															<td>Odetola Iyanu</td>
															<td>Ijebu-Ode Grammar school</td>
															<td>SS2</td>
															<td>590</td>
															<td>36 Mininutes</td>
														</tr>
													</tbody>
												</table>

												<div class="modal-footer">
													<button type="button" class="btn btn-secondary"
														@click="closeModal">Close</button>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
export default {
	data() {
		return {
			showModal: false
		}
	},
	methods: {
		closeModal() {
			this.showModal = false;
		}
	}
}

</script>

<style scoped>
.weekly-cards {
	height: 150px;
	border: 0.9px dashed black;
	border-radius: 8px;
	min-width: 10%;
	flex-shrink: 0;
	margin-right: 20px;
	/* Space between cards */
}

.weekly-cards:last-child {
	margin-right: 0;
	/* Remove margin from last card */
}

.overflow-hidden {
	overflow: hidden;
}

.view h6,
.general h6 {
	font-size: 15px;
}

.tab {
	padding: 2px;
	cursor: pointer;
}

.tab.active {
	background-color: #086914;
	color: white;
	padding: 2px;
	border-radius: 25px;
}

.circle-holder {
	display: flex;
	/* Display the items in a row */
	justify-content: space-between;
	/* Space out the items evenly */
}

.item {
	display: flex;
	align-items: center;
	/* Align circles and text vertically */
}

.circle-green {
	width: 20px;
	height: 20px;
	border-radius: 50%;
	background-color: #0A6914;
}

.circle-yellow {
	width: 20px;
	height: 20px;
	border-radius: 50%;
	background-color: #E7A722;
}

.circle-red {
	width: 20px;
	height: 20px;
	border-radius: 50%;
	background-color: #CA430D;
}

.text {
	color: #666666;
	font-size: 12.18px;
	font-weight: 500;
}

.task {
	color: black;
	font-size: 13px;
	font-weight: 500;
	text-align: center;
	margin-left: -40px;
}

.lesson-note {
	color: black;
	font-size: 15px;
	font-weight: 400;
}

.lesson-notes {
	color: black;
	font-size: 13px;
	font-weight: 400;
}

.total-notes {
	color: black;
	font-size: 7px;
	font-weight: 300;
	margin: 10px auto;
}

.lesson-icon {
	width: 30px;
	height: 30px;
	object-fit: contain;
}

.second-lesson-icon {
	width: 25px;
	height: 25px;
	object-fit: contain;
}

.note-number {
	color: black;
	font-size: 16.56px;
	font-weight: 700;
}

.vertical-divider {
	width: 1px;
	background-color: #eceeef;
	height: auto;
}

.awards {
	background: url(/images/Award_bg-removebg-preview.png) no-repeat center center;
	background-size: cover;
	position: relative;
}

.top-learner {
	color: black;
	font-size: 25px;
	font-weight: 600;
	margin-left: -30px;
}

.student-image {
	position: absolute;
	left: 56px;
	bottom: 65px;
}

.student-image img {
	width: 50px;
	height: 50px;
}

.name-holder {
	margin-left: -30px !important;
}

.record {
	margin-left: 160px;
	width: 40%;
}

.table-head {
	color: #77838F;
	font-size: 11.82px;
	font-weight: 500;
	text-transform: uppercase;
	letter-spacing: 0.86px;
	word-wrap: break-word;
	border: none;
}

.columns td {
	color: #393649;
	font-size: 12.81px;
	font-weight: 500;
	letter-spacing: 0.99px;
	word-wrap: break-word
}

.point-time {
	color: black;
	font-size: 9.81px;
	font-weight: 400;
	word-wrap: break-word
}

.view-button {
	background: #0A6914;
	border-radius: 16.42px;
	color: white;
	font-size: 15px;
	font-weight: 700;
	letter-spacing: 0.66px;
	padding: 5px 3px;
}

.monthly-top {
	background: url(/images/Award_bg-removebg-preview.png) no-repeat center center;
	background-size: cover;
	position: relative;
}

.monthly-top h1 {
	color: #7bb113;
	text-align: center;
	font-weight: 900;
	font-family: poppins;
	font-size: 45px;
}

.top-name-holder {
	text-align: center;
}

.sch-crd {
	font-size: 10px;
	font-weight: 900;
}

.name-crd {
	font-size: 15px;
	font-weight: 900;
}

.special-cards {
	height: 170px;
}

.has-search .form-control-feedback {
	position: absolute;
	z-index: 2;
	display: block;
	width: 2.5rem;
	height: 2.5rem;
	line-height: 2.5rem;
	text-align: center;
	pointer-events: none;
	color: #aaa;
}

.has-search .form-control {
	padding-left: 2.5rem;
}


@media only screen and (min-width: 360px) and (max-width: 800px) {
	.special-cards {
		height: auto !important;
	}
}
</style>
