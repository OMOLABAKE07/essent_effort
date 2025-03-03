<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-12" v-if="applicantsCount">
          <div class="alert alert-info">
            Note! The CAS excel file supports MS-Excel 2016 or higher versions.
            Otherwise use the open source WPS Application.
            <a href="https://www.wps.com"
              ><button class="btn btn-primary ml-2">Download WPS</button></a
            >
          </div>
        </div>
        <div class="col-sm-2">
          <button @click="$bvModal.show('create-card')" class="widget-link-tag">
            <div class="card mb-3 widget-chart">
              <div class="icon-wrapper rounded-circle">
                <div class="icon-wrapper-bg bg-primary"></div>
                <i :class="'pe-7s-tools text-primary'"></i>
              </div>
              <div class="widget-numbers">Create Application</div>
            </div>
          </button>
          <div class="card mb-3 bg-success widget-chart">
            <div class="text-center font-weight-bold text-white">
              <div class="row">
                <div class="col-6 p-0">
                  Registered
                  <h2>{{ applicantsCount }}</h2>
                </div>
                <div class="col-6">
                  CAS
                  <h2>{{ countIsUploadedYes.length }}</h2>
                </div>
                <div class="col-12 text-center">Learners</div>
              </div>
            </div>
          </div>
          <!-- &&
              countIsPaid.length > 0 -->
          <div
            class="card bg-secondary widget-chart"
            v-if="
              ($page.props.auth.school.school_category == 'aprivate' ||
                $page.props.auth.school.school_category == 'uprivate') &&
              applicantsCount
            "
          >
            <button
              class="btn btn-success px-0 btn-block"
              @click="downloadExcel"
            >
              <i class="pe-7s-cloud-download"></i>
              <span v-if="Dloading" class="fa fa-spinner fa-spin fa-2x"></span>
              <span v-else style="font-size: 12px">
                Download CASS Template
              </span>
            </button>
            <br />
            <button
              class="btn btn-warning btn-block"
              @click="$bvModal.show('upload-result')"
            >
              <i class="pe-7s-cloud-upload"></i>
              Upload Result
            </button>
          </div>

          <div
            class="card bg-secondary widget-chart"
            v-if="
              $page.props.auth.school.school_category != 'aprivate' &&
              $page.props.auth.school.school_category != 'uprivate'
            "
          >
            <button
              class="btn btn-success px-0 btn-block"
              @click="downloadExcel"
            >
              <i class="pe-7s-cloud-download"></i>
              <span v-if="Dloading" class="fa fa-spinner fa-spin fa-2x"></span>
              <span v-else style="font-size: 12px">
                Download CASS Template
              </span>
            </button>
            <br />
            <button
              class="btn btn-warning btn-block"
              @click="$bvModal.show('upload-result')"
            >
              <i class="pe-7s-cloud-upload"></i>
              Upload Result
            </button>
          </div>
          <!-- attendance button -->

          <div
            class="card bg-secondary widget-chart"
            v-if="
              ($page.props.auth.school.school_category == 'uprivate' ||
                $page.props.auth.school.school_category == 'aprivate') &&
              applicantsCount &&
              countIsPaid.length > 0
            "
          >
            <button
              class="btn btn-success px-0 btn-block"
              @click="downloadExcelAttendance"
            >
              <i class="pe-7s-cloud-download"></i>
              <span v-if="D2loading" class="fa fa-spinner fa-spin fa-2x"></span>
              <span v-else style="font-size: 12px">
                Download Attendance Template
              </span>
            </button>
          </div>

          <div
            class="card bg-secondary widget-chart"
            v-if="
              $page.props.auth.school.school_category != 'aprivate' &&
              $page.props.auth.school.school_category != 'uprivate'
            "
          >
            <button
              class="btn btn-success px-0 btn-block"
              @click="downloadExcelAttendance"
            >
              <i class="pe-7s-cloud-download"></i>
              <span v-if="D2loading" class="fa fa-spinner fa-spin fa-2x"></span>
              <span v-else style="font-size: 12px">
                Download Attendance Template
              </span>
            </button>
          </div>
          <!-- end attendance -->
        </div>
        <div class="col-sm-10">
          <div class="mb-3 card">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Applicants
              </div>
              <div class="btn-actions-pane-right actions-icon-btn">
                <div class="col-md-12 my-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Admissions</span>
                    </div>
                    <select
                      class="form-control custom"
                      v-model="admission"
                      @change="
                        fetchParentApplicants(admission);
                        approvedPayment(admission);
                      "
                    >
                      <option value="">--select admission--</option>
                      <option
                        v-for="(adm, i) in bece_admissions"
                        :key="i"
                        :value="adm.id"
                      >
                        {{
                          adm.session.session_name + "|" + adm.admission_name
                        }}
                      </option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <VueElementLoading
                  :active="BeceStudentloading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="col-12">
                  <div
                    class="row"
                    v-if="
                      $page.props.auth.school.school_category == 'aprivate' ||
                      $page.props.auth.school.school_category == 'uprivate'
                    "
                  >
                    <div class="col-6">
                      <div class="alert alert-danger">
                        <div class="row">
                          <div class="col-3 text-center">
                            <h3>{{ jss3StudCount ?? 0 }}</h3>
                            JSS3 Learners <br />
                            From OGSERA
                          </div>
                          <div class="col-9">
                            You still have a pending payment for
                            {{ countIsPaid.length }} learner(s). <br />
                            SELECT the appropriate learners from the list and
                            make neccessary payments for the registration. Then,
                            click on the Generate BECE Code button to enable
                            download of the result template and subsequent
                            upload of the CAS<br />

                            <!-- <ul>
                                                <li v-for="(payment, i) in admissions.admission_payments" :key="i">
                                                    {{ payment.payment_schedule.payment_name.name  }}
                                                    <span class="float-right">
                                                        <strong>{{ payment.payment_schedule.amount }}</strong>
                                                    </span>
                                                </li>
                                            </ul> -->
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-6">
                      <div class="alert alert-info">
                        <p class="text-danger">
                          <strong
                            >Please, ensure that only the platform fee is paid
                            to Globus account</strong
                          >
                        </p>
                        <div v-if="admissions.apply_status == 'active'">
                          <div
                            class="row my-3"
                            v-for="(adm, i) in admissions.admission_payments"
                            :key="i"
                          >
                            <div class="col-8">
                              <h6>
                                <strong
                                  >₦{{
                                    (
                                      adm.payment_schedule.amount *
                                      calculateSelected.length
                                    ).toLocaleString()
                                  }}</strong
                                >
                                ({{ adm.payment_schedule.payment_name.name }})
                              </h6>
                            </div>

                            <div class="col-4">
                              <button
                                class="btn btn-primary btn-sm"
                                @click="
                                  fetchApprovedStudentPaymentForBece(
                                    adm.payment_schedule.id
                                  )
                                "
                                v-if="
                                  i == 0 &&
                                  approved_std_payment[0] < applicantsCount
                                "
                              >
                                Make Payment
                              </button>
                              <span
                                class="btn btn-secondary btn-sm"
                                :disabled="true"
                                v-if="
                                  i == 0 &&
                                  approved_std_payment[0] >= applicantsCount
                                "
                                >paid</span
                              >
                              <!-- makePayment(adm.payment_schedule.id, true); -->

                              <button
                                class="btn btn-primary btn-sm"
                                @click="
                                  fetchApprovedStudentPaymentForBece(
                                    adm.payment_schedule.id,
                                    true
                                  )
                                "
                                v-if="
                                  i ==
                                    admissions.admission_payments.length - 1 &&
                                  approved_std_payment[1] < applicantsCount
                                "
                              >
                                Make Payment
                                <!-- :disabled="
                                  i ==
                                    admissions.admission_payments.length - 1 &&
                                  approved_std_payment[0] < applicantsCount
                                " -->
                              </button>
                              <span
                                class="btn btn-secondary btn-sm"
                                :disabled="true"
                                v-if="
                                  i ==
                                    admissions.admission_payments.length - 1 &&
                                  approved_std_payment[1] >= applicantsCount
                                "
                                >paid</span
                              >
                            </div>
                          </div>
                        </div>

                        <div class="alert alert-info" v-else>
                          You can no longer apply for this admission, meanwhile,
                          you can complete your BECE registration for the
                          applied students
                        </div>

                        <div class="">
                          Click on this Button to Generate BECE Code
                          <button
                            class="btn btn-primary mr-3"
                            @click="generateBeceCode()"
                            v-if="approved_std_payment[1] >= 0"
                          >
                            Generate Bece Code
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div v-else>
                    <div class="row">
                      <div class="col-6 alert alert-warning">
                        <div class="row">
                          <div class="col-3 text-center">
                            <h3>{{ jss3StudCount ?? 0 }}</h3>
                            JSS3 Learners <br />
                            From OGSERA
                          </div>
                          <div class="col-9">
                            Note: Please ensure you have completely generated
                            bece code for all registered student before
                            attempting to upload there result<br />
                          </div>
                        </div>
                      </div>
                      <div class="col-6">
                        <div
                          class="alert alert-info"
                          v-if="admissions.apply_status != 'active'"
                        >
                          You can no longer apply for this admission, meanwhile,
                          you can complete your BECE registration for the
                          applied
                        </div>

                        <div class="alert alert-info">
                          <div class="col-12">
                            <div class="">
                              Click on this Button to Generate BECE Code for
                              imported students
                              <button
                                class="btn btn-primary mr-3"
                                @click="generateBeceCode()"
                              >
                                Generate Bece Code
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-12">
                  <div
                    class="row"
                    v-if="
                      $page.props.auth.school.school_category == 'aprivate' ||
                      $page.props.auth.school.school_category == 'uprivate'
                    "
                  >
                    <div class="col-md-9">
                      <div class="alert alert-info">
                        kindly use the action button to remove the students you
                        are yet to pay for
                      </div>
                    </div>
                    <div class="col-3 text-rig">
                      <inertia-link
                        :href="'/learners_enrollment/bece/client/school-payment-history'"
                        class="float-right"
                      >
                        <button class="btn btn-warning">
                          View Payment History
                        </button>
                      </inertia-link>
                    </div>
                  </div>
                </div>

                <div class="col-md-12">
                  <VueElementLoading
                    :active="BeceStudentloading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div class="table-responsive-sm">
                    <table class="table table-bordered">
                      <tr>
                        <th>#</th>
                        <th>
                          <input
                            type="checkbox"
                            v-model="selectAll"
                            ref="rolesSelected"
                            @change="calcSelected"
                          />
                        </th>
                        <th>Basic Info</th>
                        <th>BECE NO.</th>
                        <th>Platform Fee</th>
                        <th>Bece Fee</th>
                        <th>Uploaded CAS Subjects</th>
                        <th>Result Upload Status</th>
                        <th>Result Pass Status?</th>
                        <th>Action</th>
                      </tr>
                      <tr v-for="(app, index) in applicants" :key="app.id">
                        <th>{{ index + 1 }}</th>
                        <!-- v-if="app.bece_result.length >= 9" -->
                        <th>
                          <!-- {{ app.is_paid }} -->
                          <div
                            v-if="
                              $page.props.auth.school.school_category ==
                                'aprivate' ||
                              $page.props.auth.school.school_category ==
                                'uprivate'
                            "
                          >
                            <input
                              type="checkbox"
                              v-model="selected"
                              :value="app.user_id"
                              number
                              v-if="app.is_paid == 0"
                              :name="'check' + index"
                              @change="calcSelected"
                            />
                            <!-- <span class="badge badge-success" v-else>Paid</span> -->
                          </div>
                          <span class="badge badge-success" v-else>Paid</span>
                        </th>
                        <!-- <th v-else>
                          <span class="text-danger"
                            >CASS Upload Not Complete</span
                          >
                        </th> -->
                        <th>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="app.image"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    app.lname +
                                    " " +
                                    app.fname +
                                    " " +
                                    app.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{ app.sex }}, {{ app.dob }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ app.userid }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </th>
                        <th>{{ app.applicant_number }}</th>
                        <th>
                          <div
                            class="badge badge-success pt-1"
                            v-if="app.platform_fee_paid"
                          >
                            paid
                          </div>
                          <div class="badge badge-danger pt-1" v-else>
                            Not Paid
                          </div>
                        </th>
                        <th>
                          <div
                            class="badge badge-success pt-1"
                            v-if="app.is_paid"
                          >
                            paid
                          </div>
                          <div class="badge badge-danger pt-1" v-else>
                            Not Paid
                          </div>
                        </th>

                        <th class="text-center">
                          <div class="menu-header-btn-pane pt-1">
                            <!-- @click="
                              viewSubjects(app.bece_result);
                              $bvModal.show('view-result');
                            " -->

                            <div
                              class="badge badge-success"
                              v-if="app.bece_result.length"
                              style="cursor: pointer"
                            >
                              {{ app.bece_result.length }}
                            </div>
                            <div class="badge badge-danger" v-else>
                              {{ app.bece_result.length }}
                            </div>
                          </div>
                        </th>
                        <th>
                          <div
                            class="badge badge-success pt-1"
                            v-if="app.is_uploaded"
                          >
                            Result Uploaded
                          </div>
                          <div class="badge badge-danger pt-1" v-else>
                            Result Not Uploaded
                          </div>
                        </th>
                        <th>
                          <div
                            class="badge badge-success pt-1"
                            v-if="app.is_recommended == 'recommended'"
                          >
                            Pass
                          </div>
                          <div
                            class="badge badge-danger pt-1"
                            v-else-if="app.is_recommended == 'not-recommended'"
                          >
                            Fail
                          </div>
                          <div class="badge badge-info pt-1" v-else>
                            pending
                          </div>
                        </th>
                        <th>
                          <div class="btn-actions-pane-right actions-icon-btn">
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <font-awesome-icon icon="th" />
                              </span>
                              <!-- <div>
                                        <inertia-link  :href="'/admission/client/bece/payment-history/' + app.id"  tabindex="0"  class="dropdown-item">
                                            <i class="dropdown-icon lnr-inbox"></i> View Payment History
                                        </inertia-link>
                                        </div> -->
                              <div>
                                <!-- <button v-if="app.learner_id == '' || app.learner_id == null"
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            target="blank"
                                            @click="setLearnerId(app)"
                                            >
                                            <i class="dropdown-icon lnr-inbox"></i>
                                            <span>Reconcile Learner's Id</span>
                                        </button> -->
                                <!--           v-if="-->
                                <!--  $page.props.auth.school.school_category ==-->
                                <!--  'private'-->
                                <!--"-->
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('upload-image');
                                    getCurrentData(app);
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Upload Passport</span>
                                </button>

                                <button
                                  v-if="app.is_uploaded"
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="clearResult(app.id)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Clear Result</span>
                                </button>
                              </div>
                              <div>
                                <!-- <button
                                            v-if="$page.props.auth.school.school_category == 'private'"
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="$bvModal.show('edit');getCurrentData(app)"
                                            >
                                            <i class="dropdown-icon lnr-inbox"></i>
                                            <span>Edit Applicants</span>
                                        </button> -->
                              </div>

                              <div
                                v-if="
                                  ($page.props.auth.school.school_category ==
                                    'aprivate' ||
                                    $page.props.auth.school.school_category ==
                                      'uprivate') &&
                                  !app.is_paid
                                "
                              >
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="remove(app.id)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Remove Student</span>
                                </button>
                              </div>

                              <div
                                v-if="
                                  $page.props.auth.school.school_category ==
                                  'public'
                                "
                              >
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="remove(app.id)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Remove Student</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                        </th>
                      </tr>
                    </table>
                  </div>
                </div>
              </div>
              <div class="row" v-if="!applicants.length">
                <VueElementLoading
                  :active="BeceStudentloading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="col-12 alert alert-info text-center">
                  <h5>You have no Application created yet</h5>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal
      id="create-card"
      size="lg"
      hide-footer
      title="Create Application BECE."
    >
      <createAcct
        :my_modal="this.$bvModal"
        :admission="admissions"
        @student-imported="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <!-- END create Application modal -->
    <b-modal
      id="upload-image"
      size="lg"
      hide-footer
      title="Upload Application BECE Passport."
    >
      <uploadPassport
        :my_modal="this.$bvModal"
        :user="{ id: current.id, img: current.img }"
        @update-image="fetchParentApplicants(admissions.id)"
      />
      <!-- <ChangeImage
        :my_modal="this.$bvModal"
        :user="{ id: current.id, img: current.img, type: 'Student' }"
        @update-image="fetchParentApplicants(admissions.id)"
      /> -->
    </b-modal>
    <b-modal id="edit" size="lg" hide-footer title="Edit  BECE Application.">
      <editBece
        :my_modal="this.$bvModal"
        :user="current"
        @update="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <!-- create Application modal -->
    <b-modal
      id="change-school"
      size="md"
      hide-footer
      title="Change Applicant School."
    >
      <ChangeSchool
        :my_modal="this.$bvModal"
        :applicant_id="current_applicant_id"
        :id="current_id"
        @schoolChanged="schoolChanged"
      />
    </b-modal>
    <!-- END create Application modal -->

    <!-- upload result modal -->
    <b-modal
      id="upload-result"
      size="md"
      hide-footer
      title="Upload Bulk Result for BECE Applicants"
    >
      <UploadResult
        :my_modal="this.$bvModal"
        :admId="admissions.id"
        @student-imported="fetchParentApplicants(admissions.id)"
      />
    </b-modal>
    <!-- END upload result modal -->

    <!-- upload result modal -->
    <b-modal
      id="view-approved-student"
      size="xl"
      hide-footer
      title="All Approved Student Payment Info"
    >
      <ApprovedStudentPayment
        :my_modal="this.$bvModal"
        :existing_paid_student_data="existing_paid_student_data"
      />
    </b-modal>
    <!-- END upload result modal -->

    <b-modal
      id="view-result"
      size="lg"
      hide-footer
      title="View Uploaded Result"
    >
      <table class="table">
        <thead>
          <th>S/N</th>
          <th>Subject</th>
          <th>CA1</th>
          <th>CA2</th>
          <th>CA3</th>
          <th>CAS Total</th>
          <th>Objective</th>
          <th>Theory</th>
          <th>Total Score</th>
        </thead>
        <tbody>
          <tr v-for="(res, i) in results" :key="i">
            <td>{{ i + 1 }}</td>
            <td>{{ res.subject && res.subject.subject_name }}</td>
            <td>{{ res.CA1 }}</td>
            <td>{{ res.CA2 }}</td>
            <td>{{ res.CA3 }}</td>
            <td>{{ res.ca_computed }}</td>
            <td>{{ res.Exam1 }}</td>
            <td>{{ res.Exam2 }}</td>
            <td>{{ res.total_score }}</td>
          </tr>
        </tbody>
      </table>
    </b-modal>
    <!-- END upload result modal -->
  </div>
</template>

  <script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import createAcct from "./partials/create";
import ChangeSchool from "./partials/ChangeSchool";
import UploadResult from "./partials/UploadResult";
import ApprovedStudentPayment from "./partials/ApprovedStudentPayment.vue";
import uploadPassport from "./partials/ChangeImage.vue";
import ChangeImage from "../../../Auth/Profile/ChangeImage";
import editBece from "./partials/Edit.vue";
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
    createAcct,
    ChangeSchool,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    UploadResult,
    uploadPassport,
    editBece,
    ChangeImage,
    ApprovedStudentPayment,
  },
  data: () => ({
    heading: "BECE Applications",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    loading: false,
    Dloading: false,
    D2loading: false,
    BeceStudentloading: true,
    admission_id: "",
    current_applicant_id: "",
    current_id: "",
    loading_text: "",
    current: {},
    applicants: [],
    countIsPaid: [],
    countIsPaidYes: [],
    results: [],
    countIsUploadedYes: [],
    applicantsCount: 0,
    calculateSelected: [],
    admissions: {},
    bece_admissions: {},
    admission: {},
    filter: {},
    count: 0,
    approved_std_payment: 0,
    jss3StudCount: 0,
    selected: [],
    existing_paid_student_data: [],
    curriculum_subject: [],
  }),
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getAllJss3StudentsCount();
    this.getActiveAdmissions();
    this.getSchoolCurriculumSubject();
  },
  methods: {
    fetchParentApplicants(id = null) {
      this.BeceStudentloading = true;
      this.loading_text = "Please Wait ...";
      axios
        .get(
          route("learners_enrollment.bece.client.get_applicant", {
            admission_id: id,
            school_id: this.$page.props.auth.school.id,
          })
        )
        .then((res) => {
          this.applicants = res.data;

          this.requery_if_private(res.data);

          this.applicantsCount = this.applicants.length;

          this.countIsPaid = this.applicants.filter((ele) => {
            return ele.is_paid;
          });

          this.countIsPaidYes = this.applicants.filter((ele) => {
            return ele.is_paid && !ele.applicant_number;
          });

          this.countIsUploadedYes = this.applicants.filter((ele) => {
            return ele.is_uploaded && ele.applicant_number;
          });
          this.BeceStudentloading = false;
          this.approvedPayment(id);
        })
        .catch((err) => {
          this.BeceStudentloading = false;
        })
        .finally(() => {
          this.BeceStudentloading = false;
          this.loading_text = "";
        });
    },
    getAllJss3StudentsCount(id = null) {
      // return alert(id);
      this.BeceStudentloading = true;
      axios
        .get(
          route("learners_enrollment.bece.client.get_Jss3_student_count", {
            school_id: this.$page.props.auth.school.id,
          })
        )
        .then((res) => {
          this.jss3StudCount = res.data;
        })
        .catch((err) => {
          this.BeceStudentloading = false;
        })
        .finally(() => {
          this.BeceStudentloading = false;
        });
    },
    calcSelected() {
      this.calculateSelected = this.selected;
    },
    getSelected() {},
    downloadExcel() {
      // return console.log(this.admission, this.admissions, 999);

      this.$swal({
        icon: "info",
        title: "Download Student Excel template",
        text: "Are you sure you are done generating all applicants Bece Code?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.Dloading = true;
          axios({
            url: route("learners_enrollment.bece.client.downloadTemplate"),
            method: "post",
            data: {
              applicantData: this.applicants,
              school_id: this.$page.props.auth.school.id,
              admId: this.admission ? this.admission : this.admissions.id,
            },
            responseType: "blob",
          })
            .then((response) => {
              var fileURL = window.URL.createObjectURL(
                new Blob([response.data])
              );
              var fileLink = document.createElement("a");

              fileLink.href = fileURL;
              fileLink.setAttribute(
                "download",
                this.$page.props.active_session.session.session_name +
                  "_" +
                  this.$page.props.auth.school.school_name +
                  "_BECE_result_template.xlsx"
              );
              document.body.appendChild(fileLink);

              fileLink.click();
              this.Dloading = false;
            })
            .finally(() => {
              this.Dloading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });

      //<!-- ///// -->
    },
    downloadExcelAttendance() {
      this.$swal({
        icon: "info",
        title: "Download Student Excel template",
        text: "Are you sure you are done generating all applicants Bece Code?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.D2loading = true;
          axios({
            url: route(
              "learners_enrollment.bece.client.downloadAttendanceTemplate"
            ),
            method: "post",
            data: {
              // applicantData: this.applicants,
              school_id: this.$page.props.auth.school.id,
              admId: this.admission ? this.admission : this.admissions.id,
            },
            responseType: "blob",
          })
            .then((response) => {
              var fileURL = window.URL.createObjectURL(
                new Blob([response.data])
              );
              var fileLink = document.createElement("a");

              fileLink.href = fileURL;
              fileLink.setAttribute(
                "download",
                this.$page.props.active_session.session.session_name +
                  "_" +
                  this.$page.props.auth.school.school_name +
                  "_BECE_result_template.xlsx"
              );
              document.body.appendChild(fileLink);

              fileLink.click();
              this.D2loading = false;
            })
            .finally(() => {
              this.D2loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });

      //<!-- ///// -->
    },

    getActiveBeceAdmission(id) {
      this.BeceStudentloading = true;
      axios
        .get(route("admission.getBeceOpenedAdmissions", { id: 2 }))
        .then((res) => {
          this.admissions = res.data;

          this.fetchParentApplicants(id);
          this.BeceStudentloading = false;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.BeceStudentloading = false;
        });
    },

    getSchoolCurriculumSubject() {
      axios
        .get(
          route("learners_enrollment.bece.client.school_curriculum_subject", {
            school_id: this.$page.props.auth.school.id,
          })
        )
        .then((res) => {
          this.curriculum_subject = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },

    generateBeceCode() {
      this.loading = true;
      axios
        .get(
          route("learners_enrollment.bece.client.generate_bece_code", {
            admission_id: this.admissions.id,
            school_id: this.$page.props.auth.school.id,
          })
        )
        .then((res) => {
          toastr["success"]("Bece Number Generated Successfully", "Success");
          this.fetchParentApplicants(this.admissions.id);
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    viewSubjects(data) {
      this.results = data;
    },
    fetchApprovedStudentPaymentForBece(id, status = false) {
      this.loading = true;
      axios
        .post(
          route("learners_enrollment.bece.client.payment_student_approve", {
            payment_schedule_id: id,
          }),
          { selectedApplicant: this.selected, admission: this.admissions }
        )
        .then((res) => {
          this.existing_paid_student_data =
            res.data && res.data.check_existing_paid_for_student;

          if (this.existing_paid_student_data.length > 0) {
            this.$bvModal.show("view-approved-student");
          } else {
            if (status == true) {
              this.makePayment(id, true);
            } else {
              this.makePayment(id);
            }
          }
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    makePayment(id, status = false) {
      if (this.selected.length) {
        // if (status && this.approved_std_payment[0] < this.applicantsCount) {
        //   this.$swal(
        //     "Cancelled",
        //     "Please Ensure you have completed the payment of platform fee for all your students",
        //     "info"
        //   );
        //   this.loading = false;
        //   return;
        // }
        this.$swal({
          icon: "warning",
          title:
            status == false
              ? "Please, ensure that only the platform fee is paid to Globus account"
              : "Pay for Bece Application fee",
          text: "Are you sure you want to perform this operation?",
          type: "warning",
          showCancelButton: true,
          confirmButtonText: "Yes Continue!",
          cancelButtonText: "No, Exit!",
          cancelButtonColor: "#d92550",
          showCloseButton: true,
          showLoaderOnConfirm: true,
        }).then((result) => {
          if (result.value) {
            // this.$inertia
            axios
              .post(
                route("learners_enrollment.bece.client.payment", {
                  payment_schedule_id: id,
                }),
                {
                  selectedApplicant: this.selected,
                  admission: this.admissions,
                  status: status,
                }
              )
              .then((res) => {
                console.log(res?.data?.status, 8474);

                if (res?.data?.status == false) {
                  this.makeSkoolPayPayment(res.data);
                } else {
                  this.$inertia
                    .post("/learners_enrollment/bece/client/payment/" + id, {
                      selectedApplicant: this.selected,
                      admission: this.admissions,
                      status: status,
                    })
                    .then((res) => {
                      //  this.payWithAutocredit(res.data)
                    })
                    .catch((err) => {
                      // this.$swal("Error", err.response.data.message, "error");
                    })
                    .finally(() => {
                      this.loading = false;
                    });
                }
                // this.applicants = res.data;
              })
              .catch((err) => {
                // this.$swal("Error", "Network Issue.Pls try again ", "error");
              })
              .finally(() => {
                this.loading = false;
              });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
        });
      } else {
        toastr["error"](
          "Please Select at least one student for payment",
          "Error"
        );
      }
    },

    fetchPayHistory(applicant_id) {
      this.loading = true;
      axios
        .post(
          route("admission.client.bece.fetch_bece_payment_history", {
            user_id: applicant_id,
          })
        )
        .then((res) => {
          this.history = res.data;
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    async requery_if_private(data) {
      // this is to find a student that has not paid from the students on this page..
      // if found, and the school is private school, fetch the payment history of that student and start running
      // check status on each of the students payment history provided the transaction is pending...

      var findStudent = data.find((stu) => {
        return stu.is_paid == "no";
      });

      if (
        (this.$page.props.auth.school.school_category == "uprivate" ||
          this.$page.props.auth.school.school_category == "aprivate") &&
        findStudent
      ) {
        try {
          var studentHistories = await axios.post(
            route("admission.client.bece.fetch_bece_payment_history", {
              user_id: findStudent.id,
            })
          );

          studentHistories.data.forEach((ele) => {
            if (ele.status == "pending") {
              this.checkStatus(findStudent.id, ele.batch_id);
            }
          });
          // if(this.count){
          //   this.fetchParentApplicants(this.admissions.id);
          // }
          // this.count++;
        } catch (error) {}
      }
    },

    checkStatus(applicant_id, batch_id) {
      this.loading = true;
      axios
        .post(
          route("admission.client.bece.pay_callback", {
            user_id: applicant_id,
          }),
          { request_id: batch_id }
        )
        .then((res) => {
          this.fetchParentApplicants(this.admissions.id);
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    approvedPayment(admission) {
      this.loading = true;
      axios
        .get(
          route("learners_enrollment.bece.client.get_approved_payment", {
            admission_id: admission ? admission : this.admissions.id,
            school_id: this.$page.props.auth.school.id,
          })
        )
        .then((res) => {
          this.approved_std_payment = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    getCurrentData(data) {
      this.current = data;
    },

    schoolChanged() {
      this.$inertia.visit("/ce");
    },

    remove(bece_id) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Remove Student From BECE",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          let uri = this.route("learners_enrollment.bece.client.remove", {
            bece_id: bece_id,
          });
          axios
            .post(uri, { admission: this.admissions })
            .then((res) => {
              toastr["success"]("Students Removed successfully", "Success");
              this.fetchParentApplicants(this.admissions.id);
              this.closeMe();
            })
            .catch((err) => {
              this.$swal("Cancelled", err.response.data.message, "info");
            })
            .finally(() => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    setLearnerId(learner_deatails) {
      this.loading = true;
      axios
        .post(
          route("script_distribution.admin.script.reconcile_learner", {
            details: learner_deatails,
          })
        )
        .then((res) => {
          this.fetchParentApplicants(this.admissions.id);
          if (res.status == 200) {
            toastr.success(res.data.message);
          } else if (res.status == 205) {
            toastr.error(res.data.message);
          } else if (res.status == 206) {
            toastr.error(res.data.message);
          } else if (res.status == 405) {
            toastr.error(res.data.message);
          }
        })
        .catch((err) => {
          this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getActiveAdmissions() {
      let url = this.route("admission.getBeceAdmissions");
      axios.get(url).then((res) => {
        this.bece_admissions = res.data;
        var adm = this.bece_admissions.filter(function (ele) {
          return (ele.status = "active");
        });
        this.admission = adm[0].id;

        this.getActiveBeceAdmission(this.admission);
      });
    },

    clearResult(id) {
      this.loading = true;
      this.$swal({
        icon: "warning",
        title: "Clear Students Uploaded Result",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          let url = route("learners_enrollment.bece.client.clearResult", {
            id: id,
          });
          axios
            .get(url)
            .then(({ data }) => {
              this.loading = false;
              this.fetchParentApplicants(this.admissions.id);
              toastr["success"]("Records Cleared", "Success");
            })
            .catch((err) => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
  },

  computed: {
    selectAll: {
      get: function () {
        return this.applicants
          ? this.selected.length == this.applicants.length
          : false;
      },
      set: function (value) {
        var selected = [];

        if (value) {
          this.applicants.forEach(function (applicant) {
            if (applicant.is_paid == 0) selected.push(applicant.user_id);
          });
        }

        this.selected = selected;
      },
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
