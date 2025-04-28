<template>
	<div>
	  <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
	  <transition name="fade" mode="out-in">
		<div class="row">
		  <div class="col-sm-2">
			<VueElementLoading :active="importLoading" spinner="line-scale" color="var(--primary)" />
			<button class="widget-link-tag" @click="getAllSSS3Students">
			  <div class="card mb-3 widget-chart">
				<div class="icon-wrapper rounded-circle">
				  <div class="icon-wrapper-bg bg-primary"></div>
				  <i :class="'pe-7s-tools text-primary'"></i>
				</div>
				<div class="widget-numbers">Import SSS3 Students</div>
			  </div>
			</button>
			<div class="card mb-3 bg-success widget-chart">
			  <div class="text-center font-weight-bold text-white">
				Registered Students
					<h2>{{count}}</h2>
			  </div>
			</div>
		  </div>
		  <div class="col-sm-10">
			<div class="mb-3 card">
			  <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
			  <div class="card-header-tab card-header">
				<div class="card-header-title font-size-lg text-capitalize font-weight-normal">
				  <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
				 NECO List
				</div>
				<div class="btn-actions-pane-right actions-icon-btn">
				  <div class="col-md-12 my-4">
					<div class="input-group">
					  <div class="input-group-prepend">
					<span class="input-group-text">Session Term</span>
					  </div>
					  <select
                class="form-control custom-select"
                v-model="filter.sessTermId"
              @change="getNecoStudents">
                <option value="">--select--</option>
                <option
                  v-for="item in session_term"
                  :key="item.id"
                  :value="item.id"
                >
                  {{ item.session_name }} {{ item.term_name }}
                </option>
              </select>
					</div>
				  </div>
				</div>
			  </div>
			  <div class="card-body">
				<div class="row">
				  <!-- <VueElementLoading :active="NecoStudentLoading" spinner="line-scale" color="var(--primary)" /> -->

				  <div class="col-12">
					<div class="row">
					  <div class="col-md-9">
						<div class="alert alert-info">
						  kindly use the remove button to remove ineligible students
						</div>
					  </div>
					  <div class="col-3">
						<div class="float-right">
							<a
                :href="`/neco-list/${$page?.props?.auth?.school?.id}/${filter.sessTermId}`"
                target="_blank"
                class="btn btn-primary"
                rel="noopener noreferrer"
              >
			  Print Students List
              </a>
							<!-- <button class="btn btn-success">
							Print Students List
						</button> -->
						</div>
					  </div>
					</div>
				  </div>

				  <div class="col-md-12">
					<!-- <VueElementLoading :active="NecoStudentLoading" spinner="line-scale" color="var(--primary)" /> -->
					<div class="table-responsive-sm">
					  <table class="table table-bordered">
						<tr>
						  <th width="5%">#</th>
						  <th width="52%">Basic Info</th>
						  <th width="15%">Program</th>
						  <th width="10%">Class</th>
						  <th width="18%">Action</th>
						</tr>
						<tr v-for="(student, index) in necoStudents" :key="student.id">
						  <th>{{index + 1}}</th>
						  <!-- " -->
						  <th>
							<div class="widget-content p-0">
							  <div class="widget-content-wrapper">
								<div class="widget-content-left mr-3">
								  <img width="42" :src="student?.registration?.user?.image" height="50"  alt="" class="rounded" />
								</div>
								<div class="widget-content-left">
								  <div class="widget-heading">
									{{student.registration?.user?.lname }} {{student.registration?.user?.mname }} {{student.registration?.user?.fname }}
								  </div>
								  <div class="widget-subheading">
									{{ student.registration?.user?.sex || 'N/A' }},
									{{ student.registration?.user?.dob || 'N/A' }}
								  </div>
								</div>
								<div class="widget-content-right">
								  <div class="badge badge-danger">
									{{student.registration?.user?.userid }}
								  </div>
								</div>
							  </div>
							</div>
						  </th>
						  <th>
							{{
      student.registration?.class_school?.class_description[0]?.class_programme[0]?.programme[0]?.name || ''
    }}
						  </th>
						  <th>
							 <div>
								{{  student.registration?.class_school?.class_description[0]?.class_programme[0]?.classess[0]?.name || 'N/A' }}    {{
		student.registration?.class_school?.class_description[0]?.name || ''
    }}
							 </div>
						  <th>
							<div>
								  <button  type="button" class="btn btn-sm btn-danger" @click="deleteStudent(student.id)">
									<span>Remove From List</span>
								  </button>
							</div>
						  </th>
						</tr>
					  </table>
					</div>
				  </div>
				</div>
				<div class="row" v-if="!necoStudents.length">
				  <VueElementLoading :active="NecoStudentLoading" spinner="line-scale" color="var(--primary)" />
				  <div class="col-12 alert alert-info text-center">
					<h5>You have no Application created yet</h5>
				  </div>
				</div>
			  </div>
			</div>
		  </div>
		</div>
	  </transition>

	  <!-- upload result modal -->
	  <b-modal id="view-approved-student" size="xl" hide-footer title="All Approved Student Payment Info">
		<ApprovedStudentPayment :my_modal="this.$bvModal"  />
	  </b-modal>

	</div>
  </template>

  <script>
  import toastr from "toastr";
  import Main from "@/Layout/Wrappers/baseLayout";
  import PageTitle from "@/Layout/Components/PageTitle";
  import { library } from "@fortawesome/fontawesome-svg-core";
  import VueElementLoading from "vue-element-loading";
  import {
	faCalendarAlt,
	faAngleDown,
	faStar,
	faAngleUp,
	faTh,
	faBusinessTime,
	faArrowLeft,
	faArrowRight,
	faCog,
	faDotCircle,
  } from "@fortawesome/free-solid-svg-icons";
  import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

  library.add(
	faAngleDown,
	faCalendarAlt,
	faStar,
	faAngleUp,
	faTh,
	faBusinessTime,
	faCog,
	faArrowLeft,
	faArrowRight,
	faDotCircle
  );
  export default {
	components: {
	  PageTitle,
	  "font-awesome-icon": FontAwesomeIcon,
	  VueElementLoading,
	},
	data: () => ({
	  heading: "NECO Registered Students",
	  subheading: ".",
	  icon: "pe-7s-plane icon-gradient bg-tempting-azure",
	  loading: false,
	  NecoStudentLoading: true,
	  session_term: [],
	  filter: {
		sessTermId: ""
	  },
	  necoStudents: [],
	  count: 0,
	  importLoading: false,
	}),
	layout: (h, page) => h(Main, [page]),
	mounted() {
	  this.getSessionTerm();
	  this.filter.sessTermId = this.$page.props.active_session.id;
	  this.school_id = this.$page.props.auth.school.id,
	  this.getNecoStudents();
	},
	methods: {
		getSessionTerm() {
      		let url = this.route("api.get_session_term");
			axios.get(url).then((res) => {
        		this.session_term = res.data.data;
        		let sessTerm = res.data.data.find((el) => el.status == "active");
        		this.activeTerm = sessTerm;
        		this.filter.sessTermId = sessTerm.id;
      		});
    	},
		getAllSSS3Students(id = null) {
            this.importLoading = true;
            this.error = null;
			const payload = {
				school_id : this.school_id,
				sesterm_id : this.filter.sessTermId,
			}

            axios
                .get(
                    route('learners_enrollment.neco.client.all_sss3_students', payload)
                )
                .then((res) => {
                    this.students = res.data;
					this.getNecoStudents();
                })
                .catch((err) => {
                    this.error = 'Failed to fetch SSS 3 students. Please try again later.';
                })
                .finally(() => {
                    this.importLoading = false;
                });
        },

		getNecoStudents(id = null) {
            this.NecoStudentLoading = true;
            this.error = null;
			const payload = {
				school_id : this.school_id,
				sesterm_id : this.filter.sessTermId,
			}

            axios
                .get(
                    route('learners_enrollment.neco.client.neco_students', payload)
                )
                .then((res) => {
                    this.necoStudents = res.data.data;
					this.count = res.data.count;
                })
                .catch((err) => {
                    this.error = 'Failed to fetch SSS 3 students. Please try again later.';
                    this.NecoStudentLoading = false;
                })
                .finally(() => {
                    this.NecoStudentLoading = false;
                });
        },
		deleteStudent(studentId) {
      this.loading = true;

      this.$swal({
        icon: 'warning',
        title: 'Delete Student',
        text: 'Are you sure you want to remove this student from the list?',
        type: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Continue!',
        cancelButtonText: 'No, Exit!',
        cancelButtonColor: '#d92550',
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then(result => {
        if (result.value) {
          this.loading = true;
          let url = this.route('learners_enrollment.neco.client.delete_student', { id: studentId });
          axios
            .post(url)
            .then(res => {
              this.loading = false;
              toastr.success('Student removed successfully');
              this.getNecoStudents();
            })
            .catch(err => {
              this.loading = false;
              toastr.error('Unable to remove student');
              console.error(err);
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal('Cancelled', 'Operation Cancelled', 'info');
          this.loading = false;
        }
      });
    },




	},
  };
  </script>

  <style>
  .widget-chart {
	text-align: center;
	padding: 1.5em;
	position: relative;
  }
  </style>
