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
								<div class="mt-lg-4  mt-md-2 mt-1 name-holder">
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
								<div class="col-lg-5 col-md-12 col-12">
									<button type="button"
										class="btn view-button btn-block d-sm-block d-md-inline-block mb-2"
										@click="$bvModal.show('view_leader_board')">
										View Leaderboard
									</button>
									<!-- Modal -->
									<div v-if="showModal" class="modal fade show mt-lg-5 pt-md-3 px-md-3" role="dialog"
										style="display: block; background: rgba(0, 0, 0, 0.5);">
										<div class="modal-dialog modal-lg" role="document"
											style="background-color: #f5f3f4;">

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<b-modal id="view_leader_board" size="lg" hide-footer title="LoaderboardModal">
			<LeaderBoardModal :my_modal="this.$bvModal" />
		</b-modal>
	</div>
</template>

<script>
import LeaderBoardModal from './LeaderBoardModal.vue';

export default {
	props: {
		my_modal: Object,
	},
	components: {
		LeaderBoardModal,
	},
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

.l-progress {
	color: black;
	font-size: 19.33px;
	font-weight: 600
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

	.top-learner {
		color: black;
		font-size: 18px;
		font-weight: 600;
		margin-left: -27px;
	}

	.name-holder {
		margin-left: -15px !important;
	}

	.name-holder h4 {
		font-size: 15px;
	}

	.name-holder h6 {
		font-size: 7px;
	}

	.record {
		margin-left: 90px;
		width: 40%;
	}

	.record span {
		font-size: 15px;
	}

	.awards {
		background-size: contain;
		background-position: top center;
		background-repeat: no-repeat;
	}
}

@media (min-width: 801px) and (max-width: 1024px) {
	.awards {
		background-size: contain;
		background-position: top center;
		background-repeat: no-repeat;
	}

	.special-cards {
		height: auto !important;
	}

	.top-learner {
		color: black;
		font-size: 18px;
		font-weight: 600;
		margin-left: -20px;
	}

	.name-holder {
		margin-left: -15px !important;
	}

	.name-holder h4 {
		font-size: 15px;
	}

	.name-holder h6 {
		font-size: 9px;
	}

	.record {
		margin-left: 90px;
		width: 40%;
	}

	.record span {
		font-size: 15px;
	}

	.awards {
		background-size: contain;
		background-position: top center;
		background-repeat: no-repeat;
	}
}
</style>
