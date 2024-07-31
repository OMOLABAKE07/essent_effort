<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="main-card mb-3 card shadow">
      <div class="card-body">
        <div class="row mb-4">
          <div class="col-md-3">
            <div
              class="card mb-3 widget-content"
              style="
                height: 80% !important;
                border: 0.57px solid #0a6914 !important;
              "
            >
              <div class="widget-content-wrapper d-flex">
                <div>
                  <div class="row">
                    <div class="col-md-4 col-4">
                      <div
                        class="p-3 text-center img-fluid"
                        style="
                          border-radius: 2px !important;
                          background-color: #7db082 !important;
                        "
                      >
                        <img
                          src="./brain_head.png"
                          alt="brain"
                          class="img-fluid"
                        />
                      </div>
                    </div>
                    <div class="col-md-8 col-8"></div>
                  </div>

                  <div class="widget-heading border-bottom mt-2 mb-3">
                    <h6
                      class="font-weight-bolder"
                      style="font-weight: 600; font-size: 12px"
                    >
                      Concept Understanding
                    </h6>
                  </div>
                  <div>
                    <h2 style="font-weight: 600; font-size: 14px">
                      <b>{{ overall_concept_understanding + "%" }}</b>
                    </h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div
              class="card mb-1 widget-content"
              style="
                height: 40% !important;
                border: 0.57px solid #0a6914 !important;
              "
            >
              <div class="widget-content-wrapper row no-gutters">
                <div class="col-md-3 col-3">
                  <div
                    class="bg-primary text-center p-3 img-fluid"
                    style="border-radius: 2px !important"
                  >
                    <img src="./Group_img.png" alt="brain" class="img-fluid" />
                  </div>
                </div>
                <div class="col-md-9 pl-md-2 col-9 pl-2">
                  <div class="widget-heading border-bottom mt-2 mb-1">
                    <h6
                      class="font-weight-bolder"
                      style="font-weight: 600; font-size: 12px"
                    >
                      Retention Rate
                    </h6>
                  </div>
                  <div>
                    <h2 style="font-weight: 600; font-size: 14px">
                      <b>{{ overall_retention_rate + "%" }}</b>
                    </h2>
                  </div>
                </div>
              </div>
            </div>
            <div
              class="card widget-content"
              style="
                height: 40% !important;
                border: 0.57px solid #0a6914 !important;
              "
            >
              <div class="widget-content-wrapper row no-gutters">
                <div class="col-md-3 col-3">
                  <div
                    class="text-center p-3 img-fluid"
                    style="
                      border-radius: 2px !important;
                      background-color: #7db082 !important;
                    "
                  >
                    <img
                      src="./Group_img_two.png"
                      alt="brain"
                      class="img-fluid"
                    />
                  </div>
                </div>
                <div class="col-md-9 col-9 pl-md-2 pl-2">
                  <div class="widget-heading border-bottom mt-2 mb-1">
                    <h6
                      class="font-weight-bolder"
                      style="font-weight: 600; font-size: 12px"
                    >
                      No. Of Note Read
                    </h6>
                  </div>
                  <div>
                    <h2 style="font-weight: 600; font-size: 14px">
                      <b>{{
                        (analytic_note_read_assessment_taken &&
                          analytic_note_read_assessment_taken.note_read_count) ||
                        0 + "%"
                      }}</b>
                    </h2>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <div
              class="card mb-3 widget-content"
              style="
                height: 80% !important;
                border: 0.57px solid #0a6914 !important;
              "
            >
              <div class="widget-content-wrapper d-flex">
                <div>
                  <div class="row">
                    <div class="col-md-4 col-4">
                      <div
                        class="p-3 text-center img-fluid"
                        style="
                          border-radius: 2px !important;
                          background-color: #7db082 !important;
                        "
                      >
                        <img src="./rocket.png" alt="brain" class="img-fluid" />
                      </div>
                    </div>
                    <div class="col-md-8 col-8"></div>
                  </div>

                  <div class="widget-heading border-bottom mt-2 mb-3">
                    <h6
                      class="font-weight-bolder"
                      style="font-weight: 600; font-size: 12px"
                    >
                      No. Of Assessment Taken
                    </h6>
                  </div>
                  <div>
                    <h2 style="font-weight: 600; font-size: 14px">
                      <b>{{
                        (analytic_note_read_assessment_taken &&
                          analytic_note_read_assessment_taken.taken_assessment) ||
                        0 + "%"
                      }}</b>
                    </h2>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-3">
            <div
              class="card mb-3 widget-content"
              style="
                height: 80% !important;
                border: 0.57px solid #0a6914 !important;
              "
            >
              <div class="row">
                <div class="col-md-12 mb-2">
                  <div class="d-flex">
                    <div
                      style="
                        background-color: #f6f4ce !important;
                        border-radius: 2px !important;
                      "
                      class="px-3 mr-2 w-50"
                    >
                      <span
                        style="
                          font-weight: 700 !important;
                          font-size: 11px !important;
                        "
                      >
                        Students Reading Ahead Of The Class
                      </span>
                    </div>
                    <div
                      style="
                        background-color: #04d500 !important;
                        border-radius: 2px !important;
                      "
                      class="px-3 w-50"
                    >
                      <span
                        style="
                          font-size: 11px !important;
                          font-weight: 800 !important;
                        "
                      >
                        Students Reading After The Class
                      </span>
                    </div>
                  </div>
                </div>
                <div class="col-md-12">
                  <div class="d-flex">
                    <div
                      style="
                        border-radius: 2px !important;
                        height: 400% !important;
                      "
                      class="card p-3 mr-2 w-50 text-center"
                    >
                      <h3
                        style="
                          font-weight: 800 !important;
                          font-size: 14px !important;
                        "
                      >
                        {{ (read_mode?.percentage_ahead_of_class || 0) + "%" }}
                      </h3>
                    </div>
                    <div
                      class="card p-3 w-50 text-center"
                      style="
                        border-radius: 2px !important;
                        height: 400% !important;
                      "
                    >
                      <h3
                        style="
                          font-size: 14px !important;
                          font-weight: 800 !important;
                        "
                      >
                        {{ (read_mode?.percentage_after_of_class || 0) + "%" }}
                      </h3>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row mb-3">
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Term</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.sessTermId"
                @change="getSchoolProgrammes(filter.sessTermId)"
              >
                <option value="">-- Select Term --</option>
                <option
                  v-for="term in sesTermAll"
                  :key="term.id"
                  :value="term.id"
                >
                  {{ term.term_name }}
                </option>
              </select>
            </div>
          </div>

          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Prog.</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.progId"
                @change="getClasses(filter.progId)"
              >
                <option value="">--Select Programme--</option>
                <option
                  v-for="prog in school_programmes"
                  :key="prog.id"
                  :value="prog.id"
                >
                  {{ prog.name }}
                </option>
              </select>
            </div>
          </div>

          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getClassesLoading == true">
                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                </span>
                <span class="input-group-text" v-else>Class</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.classDescId"
                @change="getSubject(filter.classDescId)"
              >
                <option value="">-- Select Class --</option>
                <option
                  v-for="class_desc in class_descriptions"
                  :key="class_desc.class_id"
                  :value="class_desc.class_id"
                >
                  {{ class_desc.name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getSubjectLoading == true">
                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                </span>
                <span class="input-group-text" v-else>Subject</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.subjectId"
                @change="
                  fetchConceptUnderstandAnalytic();
                  fetchRetentionRateAnalytic();
                  fetch_analytic_note_read_assessment_taken();
                  fetchReadingModeAnalytic();
                "
              >
                <option value="">-- Select Subject --</option>
                <option
                  v-for="subj in subjects"
                  :key="subj.sub_id"
                  :value="subj.sub_id"
                >
                  {{ subj.subject_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text" v-if="getWeekLoading == true">
                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                </span>
                <span class="input-group-text" v-else>Week</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="filter.weekId"
              >
                <option value="">-- Select Weeks --</option>
                <option v-for="wk in weeks" :key="wk.id" :value="wk.id">
                  {{ wk.week_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-1 mb-2 d-flex align-items-center">
            <button
              v-if="
                filter.sessTermId &&
                filter.progId &&
                filter.subjectId &&
                filter.classDescId &&
                filter.weekId
              "
              class="btn btn-sm btn-alternate btn-block"
              type="button"
              @click="
                fetchData();
                fetchConceptUnderstandPercentageData();
                fetchConceptUnderstandGraphData();
                fetchRetentionRatePercentageData();
                fetchRetentionRateGraphData();
                fetch_combined_retention_rate();
                fetch_combined_concept_understand();
                fetchConceptUnderstandAnalytic();
                fetchRetentionRateAnalytic();
                fetch_analytic_note_read_assessment_taken();
                fetchReadingModeAnalytic();
              "
            >
              FETCH
            </button>
          </div>
        </div>
        <div class="row">
          <div class="col-md-6">
            <div
              class="main-card mb-3 card"
              style="border: 1px solid #d2d3d4 !important"
            >
              <div class="card-body">
                <div class="mt-3">
                  <div class="row mb-1">
                    <div class="col-md-6 mb-2">
                      <div class="brownish p-2">
                        <span
                          >No. of Content &nbsp; :
                          <span class="ml-auto ml-3">{{
                            (analytic && analytic.content_count) || 0
                          }}</span></span
                        >
                      </div>
                    </div>
                    <div class="col-md-6 mb-2">
                      <div class="brownish p-2">
                        <span
                          >No of Student That Accessed Note :
                          {{
                            (analytic &&
                              analytic.total_student_accessed_note) ||
                            0
                          }}</span
                        >
                      </div>
                    </div>
                    <!-- <div class="col-md-2"></div> -->
                    <div class="col-md-6 mb-2">
                      <div class="brownish p-2">
                        <span
                          >No of Assessment taken &nbsp; :
                          <span class="ml-auto ml-3">{{
                            (analytic && analytic.taken_assessment) || 0
                          }}</span></span
                        >
                      </div>
                    </div>
                  </div>

                  <div class="border-top">
                    <div class="row mt-3">
                      <div class="col-md-8">
                        <div class="card">
                          <div class="card-body">
                            <h5 class="card-title">
                              <strong>Concept Understanding </strong>
                            </h5>
                            <div
                              class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0"
                            >
                              <BarChat
                                v-if="!loading"
                                :chartdata="chartdata"
                                :options="chatoptions"
                                :key="chartKey1"
                              />
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="col-md-4">
                        <div class="card">
                          <div class="card-body">
                            <div class="row">
                              <div class="col-md-12 mx-auto text-center">
                                <div class="border-bottom">
                                  <span
                                    class="d-block mb-2"
                                    style="
                                      color: #000000;
                                      font-size: 11px;
                                      font-weight: 500;
                                    "
                                    >Top Learners</span
                                  >
                                  <h3
                                    style="
                                      color: #000000;
                                      font-size: 15px;
                                      font-weight: 600;
                                    "
                                  >
                                    <strong>{{ top_learner + "%" }}</strong>
                                  </h3>
                                </div>
                                <div class="border-bottom mt-2 mb-2">
                                  <span
                                    class="d-block mb-2"
                                    style="
                                      color: #000000;
                                      font-size: 11px;
                                      font-weight: 500;
                                    "
                                    >Average learners</span
                                  >
                                  <h3
                                    style="
                                      color: #000000;
                                      font-size: 15px;
                                      font-weight: 600;
                                    "
                                  >
                                    <strong>{{ avg_learner + "%" }}</strong>
                                  </h3>
                                </div>
                                <div class="border-bottom mt-2 mb-2">
                                  <span
                                    class="d-block mb-2"
                                    style="
                                      color: #000000;
                                      font-size: 11px;
                                      font-weight: 500;
                                    "
                                    >Struggle Learner</span
                                  >
                                  <h3
                                    style="
                                      color: #000000;
                                      font-size: 15px;
                                      font-weight: 600;
                                    "
                                  >
                                    <strong>
                                      {{ struggle_learner + "%" }}
                                    </strong>
                                  </h3>
                                </div>
                                <div>
                                  <button
                                    class="btn btn-success btn-alternate-success btn-block border-0 border-0"
                                    style="background: #0a6914 !important"
                                  >
                                    Download
                                  </button>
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
          <div class="col-md-6">
            <div
              class="main-card mb-3 card"
              style="border: 1px solid #d2d3d4 !important"
            >
              <div class="card-body">
                <div class="row mb-1">
                  <div class="col-md-6 mb-2">
                    <div class="brownish p-2">
                      <span
                        >No. of Assessment &nbsp; :
                        <span class="ml-auto ml-3">{{
                          (analytic && analytic.total_assessment) || 0
                        }}</span></span
                      >
                    </div>
                  </div>
                  <div class="col-md-6 mb-2">
                    <div class="brownish p-2">
                      <span
                        >No of Student That Took Assessment &nbsp; :
                        <span class="ml-auto ml-3">{{
                          (analytic && analytic.total_student_took_assement) ||
                          0
                        }}</span></span
                      >
                    </div>
                  </div>
                </div>
                <div class="border-top">
                  <div class="row mt-3">
                    <div class="col-md-8">
                      <div class="card">
                        <div class="card-body">
                          <h5 class="card-title">
                            <strong>Retention Rate</strong>
                          </h5>
                          <div
                            class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0"
                          >
                            <!-- <VueElementLoading
                              :active="loading"
                              spinner="line-scale"
                              color="var(--primary)"
                            /> -->
                            <BarChat
                              :chartdata="chartdata1"
                              :options="chatoptions1"
                              :key="chartKey2"
                            />
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-4">
                      <div class="card">
                        <div class="card-body">
                          <div class="row">
                            <div class="col-md-12 mx-auto text-center">
                              <div class="border-bottom">
                                <span
                                  class="d-block mb-2"
                                  style="
                                    color: #000000;
                                    font-size: 11px;
                                    font-weight: 500;
                                  "
                                  >Top Learners</span
                                >
                                <h3
                                  style="
                                    color: #000000;
                                    font-size: 15px;
                                    font-weight: 600;
                                  "
                                >
                                  <strong>
                                    <strong>{{
                                      percentage_retention_rate?.overall_top_percentage ||
                                      0 + "%"
                                    }}</strong></strong
                                  >
                                </h3>
                              </div>
                              <div class="border-bottom mt-2 mb-2">
                                <span
                                  class="d-block mb-2"
                                  style="
                                    color: #000000;
                                    font-size: 11px;
                                    font-weight: 500;
                                  "
                                  >Average learners</span
                                >
                                <h3
                                  style="
                                    color: #000000;
                                    font-size: 15px;
                                    font-weight: 600;
                                  "
                                >
                                  <strong>
                                    <strong>{{
                                      percentage_retention_rate?.overall_avg_percentage ||
                                      0 + "%"
                                    }}</strong></strong
                                  >
                                </h3>
                              </div>
                              <div class="border-bottom mt-2 mb-2">
                                <span
                                  class="d-block mb-2"
                                  style="
                                    color: #000000;
                                    font-size: 11px;
                                    font-weight: 500;
                                  "
                                  >Struggle Learner</span
                                >
                                <h3
                                  style="
                                    color: #000000;
                                    font-size: 15px;
                                    font-weight: 600;
                                  "
                                >
                                  <strong>
                                    <strong>{{
                                      percentage_retention_rate?.overall_struggle_percentage ||
                                      0 + "%"
                                    }}</strong></strong
                                  >
                                </h3>
                              </div>
                              <div>
                                <button
                                  class="btn btn-success btn-alternate-success btn-block border-0"
                                  style="background: #0a6914 !important"
                                >
                                  Download
                                </button>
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
        <div>
          <VueElementLoading
            :active="schemeLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div class="row">
            <div class="col-md-12">
              <div class="mb-3 card card-body shadow-none table-responsive-lg">
                <div class="row">
                  <div
                    class="col-md-6"
                    v-if="result_breakdown && result_breakdown.length > 0"
                  >
                    <div class="card">
                      <div class="card-body">
                        <table
                          class="table table-responsive-sm table-sm scheme-table table-striped table-bordered table-hover"
                        >
                          <thead>
                            <tr>
                              <th width="3%" rowspan="2">Content</th>
                              <th width="3%" rowspan="2">
                                <span
                                  class="bg-success badge badge-pill badge-success p-2"
                                  >Concept Understanding</span
                                >
                              </th>
                              <th width="3%" rowspan="2">Top Learners</th>
                              <th width="3%" rowspan="2">Average learners</th>
                              <th width="3%" rowspan="2">Struggle Learner</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr
                              v-for="(rbd, idx) in result_breakdown"
                              :key="idx"
                            >
                              <td>{{ rbd && rbd.subtopic }}</td>
                              <td>
                                {{ rbd && rbd.concept_score + " %" }}
                              </td>
                              <td>
                                {{ rbd && rbd.top_learner_percentage + " %" }}
                              </td>
                              <td>
                                {{
                                  rbd && rbd.average_learner_percentage + " %"
                                }}
                              </td>
                              <td>
                                {{
                                  rbd && rbd.struggle_learner_percentage + " %"
                                }}
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6" v-else>
                    <div class="alert alert-info text-center">
                      <h5>No Record Found</h5>
                    </div>
                  </div>
                  <div
                    class="col-md-6 mb-3"
                    v-if="
                      result_breakdown_rate_retention &&
                      result_breakdown_rate_retention.length > 0
                    "
                  >
                    <div class="card">
                      <div class="card-body">
                        <table
                          class="table table-responsive-sm table-sm scheme-table table-striped table-bordered table-hover"
                        >
                          <thead>
                            <tr style="background: #f5e4c1 !important">
                              <th width="3%" rowspan="2">Content</th>

                              <th width="3%" rowspan="2">
                                <span
                                  class="bg-warning badge badge-pill badge-success p-2"
                                  >Retention Rate</span
                                >
                              </th>
                              <th width="3%" rowspan="2">Top Learners</th>
                              <th width="3%" rowspan="2">Average learners</th>
                              <th width="3%" rowspan="2">Struggle Learner</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr
                              v-for="(
                                rbd, idx
                              ) in result_breakdown_rate_retention"
                              :key="idx"
                            >
                              <td>{{ rbd && rbd.content }}</td>
                              <td>
                                {{ rbd && rbd.retention_rate + " %" }}
                              </td>
                              <td>
                                {{ rbd && rbd.top_learners + " %" }}
                              </td>
                              <td>
                                {{ rbd && rbd.average_learners + " %" }}
                              </td>
                              <td>
                                {{ rbd && rbd.struggle_learners + " %" }}
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-6" v-else>
                    <div class="alert alert-info text-center">
                      <h5>No Record Found</h5>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Update scheme of work modal  here -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import Spinner from "vue-spinkit";
import BarChat from "../../../Charts/chart";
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
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Spinner,
    BarChat,
  },
  metaInfo() {
    return {
      title: "Scheme Of Work",
    };
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Class Analytic",
      subheading: "Manage Class Analytic",
      icon: "vsm-icon pe-7s-menu",
      schemeLoading: false,
      school_programmes: {},
      getClassesLoading: false,
      getSubjectLoading: false,
      scheme: {},
      term: [],
      classes: {},
      subjects: {},
      currentScheme: {},
      prog_classes: [],
      current: [],
      subschid: this.$cookies.get("current_sub_school"),
      filter: {
        classDescId: "",
        subjectId: "",
        progId: "",
        sessTermId: "",
        weekId: "",
      },
      sesTermAll: "",
      class_descriptions: {},
      selectedTerm: "",
      selectedClass: "",
      selectedSubj: "",
      selectedProg: "",
      selectedWeek: "",
      groupedScheme: {},
      topicFilter: {},
      school_programmes: {},
      getWeekLoading: false,
      weeks: {},
      analytic: {},
      analytic_note_read_assessment_taken: {},
      chatComponentKey: 0,
      loading: false,
      result_breakdown: {},
      result_breakdown_rate_retention: {},
      chartdata: {
        labels: [],
        datasets: [
          {
            label: "Topics",
            backgroundColor: "RGBA(37,0,191,0.32)",
            borderColor: "RGBA(37,0,191,1)",
            borderWidth: 1,
            hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            hoverBorderColor: "RGBA(0,255,0,0.99)",
            borderCapStyle: "round",
            data: null,
          },
        ],
      },
      chatoptions: {
        layout: {
          padding: {
            left: 0,
            right: 8,
            top: 0,
            bottom: 0,
          },
        },
        scales: {
          yAxes: [
            {
              ticks: {
                display: true,
                beginAtZero: true,
              },
              gridLines: {
                display: true,
              },
            },
          ],
          xAxes: [
            {
              ticks: {
                display: true,
              },
              gridLines: {
                display: true,
              },
            },
          ],
        },
        legend: {
          display: true,
        },
        responsive: true,
        maintainAspectRatio: true,
      },
      ////
      chartdata1: {
        labels: [],
        datasets: [
          {
            label: "Topics",
            backgroundColor: "RGBA(37,0,191,0.32)",
            borderColor: "RGBA(37,0,191,1)",
            borderWidth: 1,
            hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            hoverBorderColor: "RGBA(0,255,0,0.99)",
            borderCapStyle: "round",
            data: null,
          },
        ],
      },
      chatoptions1: {
        layout: {
          padding: {
            left: 0,
            right: 8,
            top: 0,
            bottom: 0,
          },
        },
        scales: {
          yAxes: [
            {
              ticks: {
                display: true,
                beginAtZero: true,
              },
              gridLines: {
                display: true,
              },
            },
          ],
          xAxes: [
            {
              ticks: {
                display: true,
              },
              gridLines: {
                display: true,
              },
            },
          ],
        },
        legend: {
          display: true,
        },
        responsive: true,
        maintainAspectRatio: true,
      },

      ////
      percentage_concept_understand: {},
      percentage_retention_rate: {},
      chartKey1: 0,
      chartKey2: 1,
      top_learner: 0,
      struggle_learner: 0,
      avg_learner: 0,
      overall_concept_understanding: 0,
      overall_retention_rate: 0,
      read_mode: {},
    };
  },
  methods: {
    getClasses() {
      this.filter.classDescId = "";
      this.getClassesLoading = true;

      axios
        .get(
          "/digital_class/teacher_lesson_note/get_class_only/" +
            this.filter.progId
        )
        .then((res) => {
          this.class_descriptions = res.data.data;
        })
        .catch((error) => {
          this.loading = false;
        })
        .finally(() => {
          this.getWeekLoading = false;

          this.getClassesLoading = false;
        });
    },
    getSubject() {
      // this.filter.subjectId = "";
      this.getSubjectLoading = true;
      axios
        .get(
          "/digital_class/teacher_lesson_note/get_programme_subject/" +
            this.filter.progId
        )
        .then((res) => {
          this.subjects = res.data.data;
        })
        .catch((err) => {
          //   swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.getSubjectLoading = false;
        });
    },
    fetch_analytic_note_read_assessment_taken(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.analytic_note_read_assessment_take"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.analytic_note_read_assessment_taken = res.data[0];
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },
    fetchData(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route("digital_class.teacher_lesson_note.fetch_analytic");
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.analytic = res.data[0];
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },
    fetchRetentionRateAnalytic(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.fetch_analytic_retention_rate"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.overall_retention_rate = res.data?.overall_retention_rate;
        })
        .catch((err) => {
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },
    fetchConceptUnderstandAnalytic(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.fetch_analytic_concept_understand"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.overall_concept_understanding =
            res.data?.overall_concept_understanding;
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },
    fetchConceptUnderstandPercentageData(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.teacher_lesson_note_percentage_concept_understand"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.top_learner = res.data.top_percentage;
          this.struggle_learner = res.data.struggle_percentage;
          this.avg_learner = res.data.avg_percentage;
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },
    fetchConceptUnderstandGraphData(filters = null, url = false) {
      this.schemeLoading = true;
      this.loading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.teacher_lesson_note_graph_concept_understand"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.chartdata.labels =
            res && res.data && res.data.map((item) => item.sub_topic_name);
          this.chartdata.datasets[0].label = "Rate(%)";
          this.chartdata.datasets[0].data =
            res && res.data && res.data.map((item) => item.concept_score);
          this.chartKey1 += 1;
        })
        .catch((err) => {
          this.schemeLoading = false;
          this.loading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
          this.loading = false;
        });
    },
    fetch_combined_concept_understand(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.teacher_lesson_note_combined_concept_understand"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.result_breakdown = res.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },

    //coment
    fetchRetentionRatePercentageData(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.teacher_lesson_note_percentage_retention_rate"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.percentage_retention_rate = res.data;
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },
    fetchRetentionRateGraphData(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.teacher_lesson_note_graph_retention_rate"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.chartdata1.labels =
            res && res.data && res.data.map((item) => item.subtopic);
          this.chartdata1.datasets[0].label = "Rate(%)";
          this.chartdata1.datasets[0].data =
            res && res.data && res.data.map((item) => item.retention_rate);

          this.chartKey2 += 1;
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },
    fetch_combined_retention_rate(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.teacher_lesson_note_combined_retention_rate"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.result_breakdown_rate_retention = res.data.retention_scores;
        })
        .catch((err) => {
          // swal("Error", this.getMessage('failedMessage'), "error");
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },
    fetchReadingModeAnalytic(filters = null, url = false) {
      this.schemeLoading = true;
      let uri = url
        ? url
        : this.route(
            "digital_class.teacher_lesson_note.lesson_note_mode_fetch"
          );
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.read_mode = res.data;
        })
        .catch((err) => {
          this.schemeLoading = false;
        })
        .finally(() => {
          this.schemeLoading = false;
        });
    },

    getSchoolProgrammes() {
      axios
        .get(
          "/digital_class/teacher_lesson_note/get_all_programmes/" +
            this.filter.sessTermId
        )
        .then((res) => {
          this.school_programmes = res.data.data;
        });
    },
    getAllTerm() {
      this.loading = true;
      axios
        .get(this.route("api.get_term"))
        .then((res) => {
          this.sesTermAll = res.data;
          this.getSchoolProgrammes();
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    checkDropdownsFilled() {
      if (
        this.selectedTerm !== "" &&
        this.selectedClass !== "" &&
        this.selectedSubj !== "" &&
        this.weeks !== ""
      ) {
        this.allDropdownsFilled = true;
      } else {
        this.allDropdownsFilled = false;
      }
    },
    loadWeeks() {
      this.getWeekLoading = true;

      axios
        .get("/digital_class/student_lesson_note/weeks")
        .then((response) => {
          this.weeks = response.data;
        })
        .catch((error) => {
          this.loading = false;
        })
        .finally(() => (this.getWeekLoading = false));
    },

    reloadData() {
      this.getAllTerm();
      this.getSchoolProgrammes();
    },
    getData() {
      this.selectedTerm = this.sesTermAll.filter(
        (e) => e.id == this.filter.sessTermId
      );
      this.selectedSubj = this.subjects.filter(
        (e) => e.id == this.filter.subjectId
      );
      this.selectedClass = this.class_descriptions.filter(
        (e) => e.id == this.filter.classDescId
      );
      this.selectedProg = this.school_programmes.filter(
        (e) => e.id == this.filter.progId
      );
      this.selectedWeek = this.weeks.filter((e) => e.id == this.filter.weekId);
    },
  },

  watch: {
    "filter.progId": function () {
      this.getClasses();
    },

    selectedTerm: "checkDropdownsFilled",
    selectedProg: "checkDropdownsFilled",
    selectedClass: "checkDropdownsFilled",
    selectedSubj: "checkDropdownsFilled",
    selectedWeek: "checkDropdownsFilled",
  },
  mounted: function () {
    this.fetchReadingModeAnalytic();
    this.reloadData();
    this.filter.sessTermId = this.$page.props.active_session.term_id;
    this.checkDropdownsFilled();
    this.loadWeeks();
  },
};
</script>

<style scoped>
.brownish {
  background: #f5e4c1 !important;
  color: #a65a3a !important;
  border-radius: 5px !important;
  font-size: 14px !important;
}
</style>
