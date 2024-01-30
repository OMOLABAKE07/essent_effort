<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Print Form
              </div>
              <div class="ml-auto pr-3">
                <button
                  class="btn btn-secondary"
                  @click="printSection('printArea')"
                >
                  <i class="fas fa-print"></i> Print Form
                </button>
              </div>
            </div>
            <div class="card-body">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="container p-2" id="printArea">
                <div class="row">
                  <div class="col-sm-1">
                    <div class="logo">
                      <img
                        src="https://ogsera.ogunstate.gov.ng/assets/web_assets/img/Ogun.png"
                        alt=""
                        height="120px"
                      />
                    </div>
                  </div>
                  <div class="col-sm-11">
                    <div class="first-text text-center">
                      <h3 style="color: green; font-weight: bold">
                        MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                      </h3>
                      <p class="others">
                        Application Form for Ogun State Teaching Experience
                        Acquisition Channel
                      </p>
                    </div>
                  </div>
                  <div class="col-sm-12">
                    <h3 class="info pt-2">
                      A. Candidate`s Personal Details
                      <div class="float-right">
                        <h3 class="bolder">{{ form.userid }}</h3>
                      </div>
                    </h3>

                    <div class="table-responsive">
                      <table class="table table-hover table-bordered table-sm">
                        <tbody>
                          <tr>
                            <td rowspan="7" width="20%">
                              <img
                                :src="form.image"
                                alt="img logo"
                                height="200px"
                                width="200px"
                              />
                            </td>
                            <td colspan="2">
                              <b>Fullname :</b>
                              {{ form.lname | capitalize }} &nbsp;
                              {{ form.fname }} &nbsp;
                              {{ form.mname }}
                            </td>
                          </tr>
                          <tr>
                            <td width="50%">
                              <b>Date of Birth :</b>
                              {{ form.dob }}
                            </td>
                            <td width="50%">
                              <b> Gender :</b>
                              {{ form.sex }}
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <b>State Of Origin :</b>
                              {{ form.lga && form.lga.state.stname }}
                            </td>
                            <td>
                              <b>LGA of Origin:</b>
                              {{ form.lga && form.lga.lganame }}
                            </td>
                          </tr>
                          <tr>
                            <td>
                              <b>phone :</b>
                              {{ form.phone }}
                            </td>
                            <td>
                              <b>Years of Expericence :</b>
                              {{
                                form.teach_qualification &&
                                form.teach_qualification &&
                                form.teach_qualification &&
                                form.teach_qualification.years_of_experience
                              }}
                            </td>
                          </tr>
                          <tr>
                            <td colspan="2">
                              <b>Residence Address :</b>
                              {{ form.address }}
                            </td>
                          </tr>
                        </tbody>
                      </table>
                    </div>
                    <h3 class="info pt-2">B. School Attended</h3>
                    <table class="table table-hover table-bordered table-sm">
                      <thead>
                        <tr>
                          <th width="5%">S/N</th>
                          <th width="15%">School Name</th>
                          <th width="5%">Graduation Year</th>
                          <th width="5%">Qualification</th>
                          <th width="15%">Grade</th>
                          <th width="5%">Specialization</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(p, i) in form.ogun_teaches" :key="i">
                          <td>{{ i + 1 }}</td>
                          <td>{{ p.school_name }}</td>
                          <td>
                            {{ p.to_year | moment("YYYY") }}
                          </td>
                          <td>{{ p.qualification }}</td>
                          <td>{{ p.grade }}</td>
                          <td>{{ p.specialization }}</td>
                        </tr>
                      </tbody>
                    </table>
                    <h3 class="info pt-2">C. Applicant's LGA/Subject Choice</h3>
                    <table class="table table-hover table-bordered table-sm">
                      <tr>
                        <th>Choice</th>
                        <td>
                          {{
                            form.teach_qualification &&
                            form.teach_qualification.category_choice
                          }}
                        </td>
                      </tr>
                      <tr>
                        <th>Local Government</th>
                        <td>
                          {{
                            form.teach_qualification &&
                            form.teach_qualification.lga.lganame
                          }}
                        </td>
                      </tr>
                      <tr>
                        <th>Major Subject</th>
                        <td>
                          {{
                            form.teach_qualification &&
                            form.teach_qualification.major_subject.subject_name
                          }}
                        </td>
                      </tr>
                      <tr>
                        <th>Minor Subject</th>
                        <td>
                          {{
                            form.teach_qualification &&
                            form.teach_qualification.minor_subject.subject_name
                          }}
                        </td>
                      </tr>
                    </table>
					<div>
						<h3 class="info pt-2">D. CBT/Screening Result</h3>
						<div class="card" v-if="this.$page.props.auth.user.is_employed == '1'">
							<div class="card-body">
								<div class="alert alert-info mx-3">
									<h2>No Score Available. SUBEB Exempted</h2>
								</div>
							</div>
						</div>
						<div v-else>
							<table
							class="table table-hover table-bordered table-sm"
							v-if="score_info"
							>
							<tr>
								<th>Agency</th>
								<td>
								{{
									form.teach_qualification &&
									form.teach_qualification.category_choice
								}}
								</td>
							</tr>
							<tr>
								<td>
								<table class="table score-table">
									<tr>
									<td>CBT</td>
									<td>{{ score_info.raw_cbt_score }}</td>
									</tr>
									<tr>
									<td>CBT(40%)</td>
									<td>{{ score_info.cbt }}</td>
									</tr>
									<tr>
									<td>Screening(60%)</td>
									<td>{{ score_info.sub_total }}</td>
									</tr>
								</table>
								</td>
								<td class="text-center">
								<h3>
									Aggregate
									<span class="h1 mt-2" style="display: block"
									>{{ score_info.grand_total }}%</span
									>
								</h3>
								</td>
							</tr>
							</table>
							<div v-else class="alert alert-info">
							<h3 class="text-center">
								New Applicants are required to take CBT
							</h3>
							</div>
						</div>
					</div>

                    <h3 class="info pt-2">
                      E. Important Information to all Applicants
                    </h3>
                    <p class="px-3" style="font-size: 18px">
                      This exercise is targeted at filling teacher vacancies in
                      rural areas and specific schools with inadequate teachers;
                      interns that are already on the Ogun TEACh should not
                      apply.
                    </p>
                    <p class="px-3" style="font-size: 18px">
                      Preference will be given to applicants whose
                      qualifications are specifically in the following teaching
                      subject areas:
                    </p>
                    <div class="row">
                      <div class="col-6">
                        <ul>
                          <li>English Language</li>
                          <li>Mathematics</li>
                          <li>Physics</li>
                          <li>Chemistry</li>
                          <li>Computer</li>
                          <li>Basic Technology</li>
                          <li>IRS</li>
                        </ul>
                      </div>
                      <div class="col-6">
                        <ul>
                          <li>CRS</li>
                          <li>Geography</li>
                          <li>History</li>
                          <li>Fine Art</li>
                          <li>Technical Drawing</li>
                          <li>Yoruba</li>
                          <li>French</li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="d-block text-center card-footer clearfix"></div>
          </div>
        </div>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { ToggleButton } from "vue-js-toggle-button";
import VueElementLoading from "vue-element-loading";

import {
  faAngleDown,
  faArrowLeft,
  faPrint,
  faArrowRight,
  faAngleUp,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp);
export default {
  props: [],
  components: {
    PageTitle,
    ToggleButton,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    faPrint,
  },
  data: () => ({
    loading: false,
    heading: "OgunTEACh Application Form",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    form: {},
    score_info: {},
  }),
  layout: (h, page) => h(Main, [page]),
  methods: {
    getDetails() {
      this.loading = true;
      axios
        .post(route("ogun_teach.get_form_user_details"))
        .then((res) => {
          this.form = res.data.prospective_teachers;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getScoreDetails() {
      this.loading = true;
      axios
        .get(route("ogun_teach.getScoreInfo"))
        .then((res) => {
          this.score_info = res.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    printSection(id) {
      this.$htmlToPaper(id);
    },
  },
  mounted() {
    this.getDetails();
    this.getScoreDetails();
  },
};
</script>

<style scoped>
.info {
  font-size: 18px !important;
}

.logo {
  /* text-align: center; */
  margin-top: 10px;
  display: inline;
}
.score-table {
  font-size: 22px;
}
.first-text {
  text-align: center;
  display: inline;
}

.others {
  font-size: 16px;
}

@media print {
  .general {
    font-size: 20px !important;
    font-weight: bold;
  }

  .primary {
    padding-top: 0px !important;
  }

  .head {
    padding-top: 10px;
  }

  .others {
    font-weight: bold !important;
    font-size: 20px;
  }

  .centre {
    font-weight: bold;
    padding-top: 10px;
  }
  h3 {
    font-size: 19px;
  }
  .others {
    font-size: 16px;
  }
  li {
    font-size: 18px !important;
  }
}
</style>
