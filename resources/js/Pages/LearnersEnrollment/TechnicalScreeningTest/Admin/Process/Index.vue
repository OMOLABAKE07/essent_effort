<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="card">
        <div class="card-header">
          Proccess Application for
          {{
            admission_data.admission &&
            admission_data.admission.session.session_name +
              " " +
              admission_data.admission.apptype.apptype_name
          }}
        </div>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-md-3 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Filter By Admissions</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.admission_id"
                  @change="getApplicableSchool()"
                >
                  <option value="">--select session--</option>
                  <option
                    v-for="adm in admissions"
                    :value="adm.id"
                    :key="adm.id"
                  >
                    {{ adm.session.session_name + " " + adm.admission_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-12 mb-3" v-if="admission_data.admission">
              <div
                class="alert alert-danger"
                v-if="admission_data.admission.status == 'inactive'"
              >
                Application processing is CLOSED for your selectd Admission
              </div>
              <div
                class="alert alert-success"
                v-if="admission_data.admission.status == 'active'"
              >
                Use the action at the from of each applicable school list of
                upload score, and admit all student who meet the school cut-off
                mark
              </div>
            </div>
          </div>
          <hr />

          <div class="row">
            <VueElementLoading
              :active="loading"
              :text="loading_text"
              spinner="line-scale"
              color="var(--primary)"
            />

            <div class="col-md-12">
              <div class="table-reponsive">
                <table class="table table-sm table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="3%">#</th>
                      <th width="30%">School Information</th>
                      <th width="5%">Cut Off Mark</th>
                      <th width="5%">Quota</th>
                      <th width="5%">Total Applied</th>
                      <th width="5%">Total Passed</th>
                      <th width="10%">Total Admitted by Choice 1</th>
                      <th width="10%">Total Admitted by Change of Schools</th>
                      <th width="10%">Total yet to be admitted</th>
                      <th width="10%">Total Admitted</th>
                      <th width="7%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(
                        app_school, index
                      ) in admission_data.applicable_schools"
                      :key="index"
                    >
                      <td>{{ index + 1 }}</td>
                      <td>
                        {{ app_school.school_name }}
                        <b>{{ app_school.school_code }}</b>
                      </td>
                      <td>{{ app_school.cutoff ?? "--Not Set--" }}</td>
                      <td>{{ app_school.quota ?? "--Not Set--" }}</td>
                      <td>
                        <a
                          href="javascript::void(0)"
                          @click="getStudent(app_school, 'tot_apply')"
                          >{{ app_school.tot_apply }}</a
                        >
                      </td>
                      <td>
                        <a
                          href="javascript::void(0)"
                          @click="getStudent(app_school, 'tot_passed')"
                          >{{ app_school.tot_passed }}</a
                        >
                      </td>
                      <td>{{ app_school.tot_admitted_without_change }}</td>
                      <td>
                        <a
                          href="javascript::void(0)"
                          @click="
                            getStudents(app_school);
                            curr = app_school;
                          "
                          >{{ app_school.tot_admitted_by_change }}</a
                        >
                        <!-- {{ app_school.tot_admitted_by_change }} -->
                      </td>
                      <td class="table-danger">
                        <a
                          href="javascript::void(0)"
                          @click="getStudent(app_school, 'yet_to_admit')"
                        >
                          {{ app_school.yet_to_admit }}
                        </a>
                      </td>
                      <td class="table-success">
                        {{ app_school.tot_admitted }}
                      </td>
                      <td
                        align="center"
                        v-if="$page.props.auth.user.user_type_id == 1"
                      >
                        <div
                          class="btn-actions-pane-right text-capitalize actions-icon-btn"
                          v-if="
                            admission_data.admission &&
                            admission_data.admission.status == 'active'
                          "
                        >
                          <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                          >
                            <span slot="button-content">
                              <font-awesome-icon icon="th" />
                            </span>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="downloadExcel(app_school.school_id)"
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>DownLoad CE Score</span>
                              </button>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setSelectedItem(app_school);
                                  $bvModal.show('upload-ce-score');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Upload CE Score</span>
                              </button>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setSelectedItem(app_school);
                                  $bvModal.show('admit-student');
                                "
                              >
                                <i
                                  class="pe-7s-note icon-gradient bg-grow-early mr-2"
                                ></i>
                                <span>Process Admission</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                        <div class="badge badge-danger" v-else>Closed</div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <b-modal
      id="admit-student"
      size="lg"
      hide-footer
      :title="'Admit student to ' + slected_data.school_name ?? ''"
    >
      <AdmitStudent
        :admission="slected_data"
        @applicant-admitted="getApplicableSchool()"
        :my_modal="this.$bvModal"
      />
    </b-modal>

    <b-modal
      id="show-students"
      size="xl"
      hide-footer
      :title="'Student List for ' + school_name_string"
    >
      <VueElementLoading
        :active="loading"
        :text="loading_text"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="text-right my-3">
        <!-- @click="printStudents" -->
        <button class="btn btn-primary" @click="printSection('printArea')">
          Print Students
        </button>

        <button class="btn btn-info ml-2" @click="downloadCSV()">
          Download CSV
        </button>
      </div>
      <vue-easy-print tableShow ref="easyPrint">
        <div class="my-3">
          <!--  -->

          <div class="text-center">
            <img
              :src="school.school_logo"
              alt=""
              style="height: 100px; width: 100px"
            />
          </div>
          <h4 class="text-center" style="margin: 1px; padding: 1px">
            {{ school.school_name }}
          </h4>
          <p class="text-center" style="margin: 1px; padding: 1px">
            <strong>
              {{ school.school_code }}
            </strong>
          </p>
          <h1 class="text-center"></h1>
          <!--  -->
        </div>
        <table class="table table-sm table-bordered table-hover" id="printArea">
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="40%">Student Info</th>
              <th width="10%">Form Number</th>
              <th width="5%">CE Score</th>
              <th width="35%">Signature</th>
              <th width="5%">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(stu, i) in students" :key="i">
              <td>{{ i + 1 }}</td>
              <td>
                <div class="widget-content p-0">
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left mr-3">
                      <img
                        width="42"
                        height="50"
                        :src="stu.image"
                        alt=""
                        class="rounded"
                      />
                    </div>
                    <div class="widget-content-left">
                      <div class="widget-heading">
                        {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                      </div>
                      <div class="widget-subheading">
                        {{ stu.sex }} {{ stu.religion }}
                      </div>
                    </div>
                    <div class="widget-content-right">
                      <div class="badge badge-danger">
                        {{ stu.userid }}
                      </div>
                    </div>
                  </div>
                </div>
              </td>
              <td>
                {{ stu.form_number }}
              </td>
              <td>{{ stu.ce_score }}</td>
              <td></td>
              <td>
                <div
                  class="badge badge-info"
                  v-if="stu.form_submit_status == 'pending'"
                >
                  {{ stu.form_submit_status }}
                </div>
                <div
                  class="badge badge-success"
                  v-if="stu.form_submit_status == 'submitted'"
                >
                  {{ stu.form_submit_status }}
                </div>
                <div
                  class="badge badge-danger"
                  v-if="stu.form_submit_status == 'declined'"
                >
                  {{ stu.form_submit_status }}
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </vue-easy-print>
    </b-modal>
    <b-modal
      id="show-students-by-change"
      size="xl"
      hide-footer
      :title="'Student List for ' + school_name_string"
    >
      <VueElementLoading
        :active="loading"
        :text="loading_text"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="text-right my-3">
        <!-- @click="printStudents" -->
        <button class="btn btn-primary" @click="printSection('printArea')">
          Print Students
        </button>

        <button class="btn btn-info ml-2" @click="downloadCSVOfChage()">
          Download CSV
        </button>
      </div>
      <vue-easy-print tableShow ref="easyPrint">
        <div class="my-3">
          <!--  -->

          <div class="text-center">
            <img
              :src="school.school_logo"
              alt=""
              style="height: 100px; width: 100px"
            />
          </div>
          <h4 class="text-center" style="margin: 1px; padding: 1px">
            {{ school.school_name }}
          </h4>
          <p class="text-center" style="margin: 1px; padding: 1px">
            <strong>
              {{ school.school_code }}
            </strong>
          </p>
          <h1 class="text-center"></h1>
          <!--  -->
        </div>
        <table class="table table-sm table-bordered table-hover" id="printArea">
          <thead>
            <tr>
              <th width="5%">#</th>
              <th width="40%">Student Info</th>
              <th width="10%">Form Number</th>
              <th width="5%">CE Score</th>
              <th width="35%">Signature</th>
              <th width="5%">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(stu, i) in students" :key="i">
              <td>{{ i + 1 }}</td>
              <td>
                <div class="widget-content p-0">
                  <div class="widget-content-wrapper">
                    <div class="widget-content-left mr-3">
                      <img
                        width="42"
                        height="50"
                        :src="stu.image"
                        alt=""
                        class="rounded"
                      />
                    </div>
                    <div class="widget-content-left">
                      <div class="widget-heading">
                        {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                      </div>
                      <div class="widget-subheading">
                        {{ stu.sex }} {{ stu.religion }}
                      </div>
                    </div>
                    <div class="widget-content-right">
                      <div class="badge badge-danger">
                        {{ stu.userid }}
                      </div>
                    </div>
                  </div>
                </div>
              </td>
              <td>
                {{ stu.form_number }}
              </td>
              <td>{{ stu.ce_score }}</td>
              <td></td>
              <td>
                <div
                  class="badge badge-info"
                  v-if="stu.form_submit_status == 'pending'"
                >
                  {{ stu.form_submit_status }}
                </div>
                <div
                  class="badge badge-success"
                  v-if="stu.form_submit_status == 'submitted'"
                >
                  {{ stu.form_submit_status }}
                </div>
                <div
                  class="badge badge-danger"
                  v-if="stu.form_submit_status == 'declined'"
                >
                  {{ stu.form_submit_status }}
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </vue-easy-print>
    </b-modal>
    <!-- upload result modal -->
    <b-modal id="upload-ce-score" size="md" hide-footer title="Upload CE SCORE">
      <UploadCeScore
        :my_modal="this.$bvModal"
        :admission_id="filters.admission_id"
        :school_id="slected_data.school_id"
        @uploaded="getApplicableSchool(filters.admission_id)"
      />
    </b-modal>
    <!-- END upload result modal -->
  </div>
</template>

<script>
import { Link } from "@inertiajs/inertia-vue";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import AdmitStudent from "./Partials/AdmitStudent";
import UploadCeScore from "./Partials/UploadCeScore";

import vueEasyPrint from "vue-easy-print";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  components: {
    PageTitle,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    Link,
    AdmitStudent,
    vueEasyPrint,
    UploadCeScore,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Technical Screening Test Application Processing Page",
      subheading: "Technical  Screening Test Application Processing.",
      loading: false,
      loading_text: "",
      icon: "fa fa-user-plus icon-gradient bg-tempting-azure",
      filters: {},
      admissions: {},
      admission_data: {},
      slected_data: {},
      students: {},
      school_name_string: {},
      school: {},
      type: "",
      curr: {},
    };
  },
  methods: {
    downloadExcel(school_id) {
      this.loading = true;
      this.loading_text = "Downloading students please wait..";
      axios({
        url: route(
          "learners_enrollment.technical_screening_test.admin.process.download_ce_score_upload"
        ),
        method: "post",
        data: {
          admission_id: this.filters.admission_id,
          school_id: school_id,
        },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;

          fileLink.setAttribute("download", "tvet_ce_score.csv");
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    getAllCEAdmission() {
      this.loading = true;
      this.loading_text = "fetching Admissions please wait..";
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.admin.setup.get_all_paginated_admission",
            { fetch_type: "non-paginated" }
          )
        )
        .then((res) => {
          this.admissions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getApplicableSchool() {
      this.loading = true;
      this.loading_text = "fetching Admissions please wait..";
      axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.admin.process.applicable_schools",
            { admission_id: this.filters.admission_id }
          )
        )
        .then((res) => {
          this.admission_data = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },

    getStudent(school, type) {
      this.loading = true;
      this.loading_text = "fetching students please wait..";
      this.school_name_string =
        school.school_name + " (" + school.school_code + ")";
      this.school = school;
      this.type = type;
      axios
        .post(
          route(
            "learners_enrollment.technical_screening_test.admin.process.get_student"
          ),
          {
            admission_id: this.filters.admission_id,
            school_id: school.school_id,
            type: type,
          }
        )
        .then((res) => {
          this.students = res.data;
          this.$bvModal.show("show-students");
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    getStudents(school) {
      this.loading = true;
      this.loading_text = "fetching students please wait..";
      this.school_name_string =
        school.school_name + " (" + school.school_code + ")";
      this.school = school;
      axios
        .post(
          route(
            "learners_enrollment.technical_screening_test.admin.process.get_student_by_change"
          ),
          {
            admission_id: this.filters.admission_id,
            school_id: school.school_id,
          }
        )
        .then((res) => {
          this.students = res.data;
          this.$bvModal.show("show-students-by-change");
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    downloadCSV() {
      this.loading = true;
      this.loading_text = "Downloading students please wait..";
      axios({
        url: route(
          "learners_enrollment.technical_screening_test.admin.process.downloadCSV"
        ),
        method: "post",
        data: {
          admission_id: this.filters.admission_id,
          school_id: this.school.school_id,
          type: this.type,
        },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;

          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session.session_name +
              "_" +
              this.$page.props.auth.school.school_name +
              "_BECE_student_list_template.csv"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    downloadCSVOfChage() {
      this.loading = true;
      this.loading_text = "Downloading students please wait..";
      axios({
        url: route(
          "learners_enrollment.technical_screening_test.admin.process.downloadCSVOfChage"
        ),
        method: "post",
        data: {
          admission_id: this.filters.admission_id,
          school_id: this.school.school_id,
          type: this.type,
        },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;

          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session.session_name +
              "_" +
              this.curr.school_name +
              "_BECE_student_list_template.csv"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.loading_text = "";
        });
    },
    printSection(id) {
      this.$refs.easyPrint.print();
    },
    setSelectedItem(d) {
      this.slected_data = d;
    },
  },

  mounted() {
    this.getAllCEAdmission();
  },
};
</script>

<style></style>
