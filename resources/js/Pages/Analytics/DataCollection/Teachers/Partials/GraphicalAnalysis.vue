<template>
  <div class="card">
    <div class="card-header">
      <h5 class="card-title">Graphical Analysis</h5>
    </div>
    <div class="card-body">
      <div class="">
        <div class="col-md-6 px-0 col-sm-12">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="row">
                <div class="col-md-9">
                  <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text" id="basic-addon1">
                        Search
                      </span>
                    </div>
                    <input
                      type="text"
                      autocomplete="off"
                      class="form-control"
                      style="width: 250px"
                      placeholder="User's Name or ID"
                      v-model="filter.user"
                    />
                  </div>
                </div>

                <div class="col-md-3 col-12">
                  <b-dropdown
                    no-flip
                    text="Search"
                    class="mb-2 mr-2"
                    variant="primary"
                    style="width: 100%"
                  >
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="searchUserButton(usertype.id)"
                      width="40%"
                      v-for="usertype in user_types"
                      :key="usertype.id"
                      :value="usertype.id"
                    >
                      {{ usertype.user_type_name }}
                    </button>
                  </b-dropdown>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="row px-0">
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Session Term</span>
              </div>
              <select
                class="form-control custom-select"
                @change="refresh"
                v-model="session_term_id"
              >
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
          <div class="col-md-4 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School Type</span>
              </div>
              <select
                name=""
                class="form-control custom-select"
                v-model="school_type_id"
              >
                <option value="">--Select--</option>
                <option
                  v-for="sch_typ in school_type"
                  :key="sch_typ.id"
                  :value="sch_typ.id"
                >
                  {{ sch_typ.type }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-3 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">School category</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="school_category"
              >
                <option value="">--Choose--</option>
                <option value="public">Public</option>
                <option value="aprivate">A.Private</option>
                <option value="uprivate">U.Private</option>
              </select>
            </div>
          </div>
          <div class="col-md-2 mb-1">
            <button
              class="btn btn-success btn-block"
              @click="refresh()"
              type="button"
            >
              Search
            </button>
          </div>
        </div>
        <div class="row mt-3">
          <div class="col-md-7">
            <div class="main-card mb-3 card">
              <div class="card-header">
                <h5 class="card-title">Teachers Distribution per L.G.A</h5>
                <div class="text-right">
                  <!-- <toggle-button  v-model="school_category" @change="getTeacherAnalyticsData(school_type_id, school_category)"
                                    :labels="{checked: 'public', unchecked: 'private'}"
                                    :color="{checked: '#7DCE94', unchecked: '#82C7EB'}"
                                    :width="80"/> -->
                  <!-- <select name="" id="chart-select" class="form-control" v-model="school_type_id" @change="getTeacherAnalyticsData(school_type_id, school_category)">
                    <option value="">--Select--</option>
                    <option v-for="sch_typ in school_type" :key="sch_typ.id" :value="sch_typ.id">{{ sch_typ.type }}</option>
                  </select> -->
                </div>
                <!-- <div class="text-right">
                <select name="" id="chart-select" class="form-control" v-model="school_type_id" @change="getStudentAnalyticsData(school_type_id); getTeacherAnalyticsData(school_type_id)">
                  <option value="">--Select--</option>
                  <option v-for="sch_typ in school_type" :key="sch_typ.id" :value="sch_typ.id">{{ sch_typ.type }}</option>
                </select>
              </div> -->
              </div>
              <div class="card-body">
                <div
                  class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0"
                >
                  <VueElementLoading
                    :active="loading2"
                    spinner="line-scale"
                    color="var(--primary)"
                  />

                  <BarChat
                    v-if="!loading"
                    :chartdata="chartdata"
                    :options="chatoptions"
                    :key="chatComponentKey"
                  />
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-5">
            <VueElementLoading
              :active="loading2"
              text="Loading analytics...."
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-3 text-left">
                  <div class="card-body">
                    <p class="text-center">Employment Type</p>
                    <div class="row">
                      <div class="col-6">
                        <span>
                          Permanent. -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications.permanent }}
                          </span>
                        </span>
                        <br />
                        <br />
                        <span>
                          P.T.A. -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications.pta }}
                          </span>
                        </span>
                      </div>
                      <div class="col-6">
                        <span>
                          N POWER. -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications.npower_teach }}
                          </span>
                        </span>

                        <br />
                        <br />
                        <span>
                          F.T.S -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications.fts }}
                          </span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card mb-3 text-left">
                  <div class="card-body">
                    <div class="d-flex justify-content-between">
                      <p>Teaching</p>
                      <p>Non Teaching</p>
                    </div>
                    <div class="row">
                      <div class="col-6">
                        <span>
                          Male. -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications2.teaching_male }}
                          </span>
                        </span>

                        <br />
                        <br />
                        <span>
                          Female -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications2.teaching_female }}
                          </span>
                        </span>
                      </div>
                      <div class="col-6">
                        <span>
                          Male. -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications2.non_teaching_male }}
                          </span>
                        </span>
                        <br />
                        <br />
                        <span>
                          Female -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications2.non_teaching_female }}
                          </span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="card mb-3 text-left">
                  <div class="card-body">
                    <p class="text-center">Retiring</p>

                    <div class="d-flex justify-content-between">
                      <p>Teaching</p>
                      <p>Non Teaching</p>
                    </div>
                    <div class="row">
                      <div class="col-6">
                        <span>
                          Male. -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications3.retired_teaching_male }}
                          </span>
                        </span>
                        <br />
                        <br />
                        <span>
                          Female -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications3.retired_teaching_female }}
                          </span>
                        </span>
                      </div>
                      <div class="col-6">
                        <span>
                          Male. -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications3.retired_non_teaching_male }}
                          </span>
                        </span>

                        <br />
                        <br />
                        <span>
                          Female -
                          <span
                            class="ml-3 text-right text-danger"
                            style="font-weight: 500; font-size: 12px"
                          >
                            {{ qualifications3.retired_non_teaching_female }}
                          </span>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- <div class="col-md-6">
                <div class="card mb-3 ">
                    <div class="card-body">
                      <table class="table table-bordered table-responsive-sm table-sm">
                        <thead>
                          <tr>
                            <th>Qualification</th>
                            <th>Count</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td>   N.C.E</td>
                            <td>   {{ qualifications4.nce }}</td>
                          </tr>
                          <tr>
                            <td>  HND with Teach Qua</td>
                            <td>   {{ qualifications4.hnd_with_teaching }}</td>
                          </tr>
                          
                          <tr>
                            <td>  B.Sc with PGDE/NCE BACK</td>
                            <td>   {{ qualifications4.bsc_pgd_back }}</td>
                          </tr>
                          <tr>
                            <td>  B.Ed/B.S(Ed) (STEM)</td>
                            <td>   {{ qualifications4.bed_stem }}</td>
                          </tr>
                          <tr>
                            <td>  B.Ed/B.S(Ed) (WSTEM)</td>
                            <td>   {{ qualifications4.bed_without_stem }}</td>
                          </tr>
                          <tr>
                            <td>  Masters</td>
                            <td>   {{ qualifications4.med_stem }}</td>
                          </tr>
                          <tr>
                            <td>  phD</td>
                            <td>   {{ Number(qualifications4.phd_with_teaching) }}</td>
                          </tr>
                        </tbody>
                      </table>

                    </div>
                  
                </div>
                
             
              </div> -->
            </div>
          </div>
        </div>

        <div class="row mt-3">
          <div class="col-md-12">
            <div class="row">
              <div class="col-md-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Type</span>
                  </div>
                  <select
                    @change="
                      fetchSubject();
                      subject_id = '';
                    "
                    name=""
                    class="form-control custom-select"
                    v-model="school_type_id2"
                  >
                    <option value="">--Select--</option>
                    <option
                      v-for="sch_typ in school_type"
                      :key="sch_typ.id"
                      :value="sch_typ.id"
                    >
                      {{ sch_typ.type }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 mb-2">
                <div class="input-group p-0 m-0">
                  <div class="input-group-append">
                    <span class="input-group-text"> Subject </span>
                  </div>
                  <select
                    name=""
                    v-model="subject_id"
                    id=""
                    class="form-control"
                  >
                    <option value="">--select--</option>
                    <option
                      v-for="(s, i) in all_subjects"
                      :key="i"
                      :value="s.id"
                    >
                      {{ s.subject_name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-4 mb-2">
                <button
                  class="btn btn-success"
                  @click="refresh2()"
                  type="button"
                >
                  Search
                </button>
              </div>
            </div>
            <div v-if="showFirstTable == true" class="card mb-5">
              <div class="card-body">
                <VueElementLoading
                  :active="loadingTable"
                  text="Loading please wait."
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive">
                  <table class="table table-bordered text-center">
                    <tbody>
                      <tr>
                        <th rowspan="2" style="padding-top: 45px !important">
                          L.G.NAME
                        </th>
                        <td colspan="3">Teaching</td>
                        <td colspan="3">Non-Teaching</td>
                        <td colspan="3">Retiring</td>
                        <td colspan="7">Highest Qualification</td>
                        <td
                          :colspan="all_core_subjects.length"
                          v-if="
                            showSubject &&
                            all_core_subjects.length &&
                            allTableAnalytics[0].subject_analytics.length
                          "
                        >
                          Teacher By Subject Taught
                        </td>
                      </tr>
                      <tr>
                        <td>Male</td>
                        <td>Female</td>
                        <td>Total</td>
                        <td>Male</td>
                        <td>Female</td>
                        <td>Total</td>
                        <td>Teaching</td>
                        <td>Non-Teaching</td>
                        <td>Total</td>
                        <td>N.C.E</td>
                        <td>HND with Teach Qua</td>
                        <td>B.Sc with PGDE/NCE BACKG</td>
                        <td>B.Ed/B.S (Ed) (S.T.E.M)</td>
                        <td>B.Ed/B.S (Ed) without (S.T.E.M)</td>
                        <td>M.Ed</td>

                        <td>PHD</td>

                        <td
                          v-for="(core, i) in allTableAnalytics[0]
                            .subject_analytics.length
                            ? all_core_subjects
                            : []"
                          :key="i"
                        >
                          {{ core.subject_code }}
                        </td>
                      </tr>
                      <tr v-for="(lga, i) in allTableAnalytics" :key="i">
                        <td class="text-left">{{ lga.lganame }}</td>
                        <td v-for="(an, ind) in lga.analytics" :key="ind">
                          <div
                            class="action_div text-capitalize actions-icon-btn"
                            v-if="Number(an.count) > 0"
                          >
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <span
                                  :class="{
                                    'text-dark':
                                      an.type == 'total_teaching' ||
                                      an.type == 'total_non_teaching' ||
                                      an.type == 'total_retired',
                                    'text-info': an.type != 'total',
                                  }"
                                >
                                  {{ an.count }}
                                </span>
                              </span>
                              <div v-if="Number(an.count) > 0">
                                <button
                                  type="button"
                                  tabindex="0"
                                  @click="view_breakDown(an, lga.id)"
                                  class="dropdown-item"
                                >
                                  <span> View </span>
                                </button>

                                <button
                                  type="button"
                                  tabindex="1"
                                  class="dropdown-item"
                                  @click="openPaginationModal(an, lga.id)"
                                >
                                  <span> Export to excel </span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                          <span
                            v-else
                            :class="{
                              'text-dark':
                                an.type == 'total_teaching' ||
                                an.type == 'total_non_teaching' ||
                                an.type == 'total_retired',
                              'text-info': an.type != 'total',
                            }"
                          >
                            {{ an.count }}
                          </span>
                        </td>
                        <td
                          v-for="(sj, index) in lga.subject_analytics"
                          :key="index + i"
                        >
                          <div
                            class="action_div text-capitalize actions-icon-btn"
                            v-if="Number(sj.count) > 0"
                          >
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <span class="text-info">
                                  {{ sj.count }}
                                </span>
                              </span>
                              <div v-if="Number(sj.count) > 0">
                                <button
                                  type="button"
                                  tabindex="0"
                                  @click="view_breakDown(sj, lga.id)"
                                  class="dropdown-item"
                                >
                                  <span> View </span>
                                </button>

                                <button
                                  type="button"
                                  tabindex="1"
                                  class="dropdown-item"
                                  @click="openPaginationModal(sj, lga.id)"
                                >
                                  <span> Export to excel </span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                          <span
                            v-else
                            :class="{
                              'text-dark':
                                sj.type == 'total_teaching' ||
                                sj.type == 'total_non_teaching' ||
                                sj.type == 'total_retired',
                              'text-info': sj.type != 'total',
                            }"
                          >
                            {{ sj.count }}
                          </span>
                        </td>
                        <!-- <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td>
                          <td><a href="">1000</a> </td> -->
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <div v-else class="card">
              <div class="card-body">
                <h5 class="">Subject</h5>
                <VueElementLoading
                  :active="loadingTable"
                  text="Loading please wait."
                  spinner="line-scale"
                  color="var(--primary)"
                />

                <div class="table-responsive">
                  <table class="table table-bordered text-center">
                    <tbody>
                      <tr>
                        <th rowspan="2" style="padding-top: 45px !important">
                          L.G.NAME
                        </th>
                        <td colspan="3">{{ subject_name }}</td>
                        <td colspan="7">Highest Qualification</td>
                        <td colspan="3">Retiring</td>
                      </tr>
                      <tr>
                        <td>Male</td>
                        <td>Female</td>
                        <td>Total</td>

                        <td>N.C.E</td>
                        <td>HND with Teach Qua</td>
                        <td>B.Sc with PGDE/NCE BACKG</td>
                        <td>B.Ed/B.S (Ed) (S.T.E.M)</td>
                        <td>B.Ed/B.S (Ed) without (S.T.E.M)</td>
                        <td>M.Ed</td>

                        <td>PHD</td>
                        <td>Male</td>
                        <td>Female</td>
                        <td>Total</td>
                      </tr>
                      <tr v-for="(lga, i) in allTableAnalytics2" :key="i">
                        <td class="text-left">{{ lga.lganame }}</td>
                        <td v-for="(d, ind) in lga.analytics" :key="ind">
                          <div
                            class="action_div text-capitalize actions-icon-btn"
                            v-if="Number(d.count) > 0"
                          >
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <span
                                  :class="{
                                    'text-dark':
                                      d.type == '_total_gender' ||
                                      d.type == '_total_retired' ||
                                      d.type == 'total_retired',
                                    'text-info': d.type != 'total',
                                  }"
                                >
                                  {{ d.count }}
                                </span>
                              </span>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  @click="
                                    view_breakDown(
                                      d,
                                      lga.id,
                                      'teachers_subject'
                                    )
                                  "
                                  class="dropdown-item"
                                >
                                  <span> View </span>
                                </button>

                                <button
                                  type="button"
                                  tabindex="1"
                                  class="dropdown-item"
                                  @click="openPaginationModal(d, lga.id)"
                                >
                                  <span> Export to excel </span>
                                </button>
                              </div>
                            </b-dropdown>
                          </div>
                          <span v-else class="text-info">{{ d.count }}</span>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <b-modal id="school_breakdown" size="lg" hide-footer>
      <template v-slot:modal-title>
        <b class="text-capitalize">View total {{ current.modal_name }}</b>
        School Breakdown
      </template>
      <SchoolBreakDown
        :subject_taught_table="subject_taught_table"
        :my_modal="this.$bvModal"
        :data="current"
        :modal_name="current.modal_name"
      />
    </b-modal>
    <b-modal
      id="show_student_search"
      hide-footer
      :title="'Student\'s Search Result'"
    >
      <showStudentSearch
        :my_modal="this.$bvModal"
        :searchFilter="filter"
        :searchType="userSelected"
      />
    </b-modal>

    <b-modal
      id="show_teachers_search"
      hide-footer
      :title="'Teacher\'s Search Result'"
    >
      <showTeacherSearch
        :my_modal="this.$bvModal"
        :searchFilter="filter"
        :searchType="userSelected"
      />
    </b-modal>
    <b-modal
      id="show_data"
      size="lg"
      hide-footer
      :title="'Download in Batches'"
    >
      <showData
        :my_modal="this.$bvModal"
        :session_term_id="session_term_id"
        :school_type_id2="school_type_id2"
        :all_subjects="all_subjects"
        :current="current"
        :data="data"
        :lga_id="lga_id"
      />
    </b-modal>
  </div>
</template>
  
<script>
import BarChat from "../../../../Charts/chart";
import VueElementLoading from "vue-element-loading";
import { ToggleButton } from "vue-js-toggle-button";
import SchoolBreakDown from "./SchoolBreakDown.vue";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import showTeacherSearch from "./showTeacherSearch";
import showData from "./showPaginatedData";

import showStudentSearch from "./showStudentSearch";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
  components: {
    BarChat,
    showTeacherSearch,
    showStudentSearch,
    showData,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    ToggleButton,
    SchoolBreakDown,
    Pagination,
  },
  data() {
    return {
      loading: false,
      loading2: false,
      school_type: {},
      school_type_id: "",
      school_type_id2: "",
      school_category: "",
      chatComponentKey: 5,
      showSubject: false,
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
      chartdata: {
        labels: [],
        datasets: [
          {
            label: "MALE",
            backgroundColor: "rgba(248, 0, 169, 0.8)",
            borderColor: "rgba(248, 0, 252, 0.8)",
            borderWidth: 1,
            hoverBackgroundColor: "rgba(238, 152, 46, 0.8)",
            hoverBorderColor: "rgba(180, 117, 40, 0.8)",
            borderCapStyle: "round",
            data: [0, 0, 0, 0, 0, 0, 0, 0, 0],
          },
          {
            label: "FEMALE",
            backgroundColor: "rgba(12, 144, 0, 1)",
            borderColor: "RGBA(0,254,0,1)",
            borderWidth: 1,
            hoverBackgroundColor: "rgba(238, 152, 46, 0.8)",
            hoverBorderColor: "rgba(180, 117, 40, 0.8)",
            borderCapStyle: "round",
            data: [0, 0, 0, 0, 0, 0, 0, 0, 0],
          },
        ],
      },
      filter: {},
      qualifications: {},
      qualifications2: {},
      qualifications3: {},
      qualifications4: {},
      table_type: "",
      allTableAnalytics: [{ subject_analytics: [] }],
      allTableAnalytics2: [],
      loadingTable: false,
      all_subjects: [],
      subject_id: "",
      all_core_subjects: [],
      session_term: [],
      session_term_id: "",
      subject_name: "",
      current: {},
      showFirstTable: true,
      subject_taught_table: false,
      userSelected: "",
      data: {},
      lga_id: "",
      user_types: {},
    };
  },
  methods: {
    view_breakDown(d, id, name = null) {
      this.subject_taught_table = this.showFirstTable == false ? true : false;
      this.current = d;
      this.current.lga_id = id;
      this.current.stype = this.school_type_id2;
      this.current.session_term_id = this.session_term_id;
      if (d.type == "subject_taught") this.current.only_subject = d.type;
      if (name != null) {
        this.current.subject_id = this.subject_id;
        this.current.only_subject = "subject_taught";
      }
      this.getname();
      this.$bvModal.show("school_breakdown");
    },
    getUserType() {
      this.loading = true;
      axios
        .get(route("core.users.get_user_type"))
        .then((res) => {
          this.user_types = res.data.data.filter((element) => {
            if ([1, 2, 5, 6].every((item) => item != element.id)) return true;
          });
          //  console.log(this.user_types.id);
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    searchUserButton(id) {
      this.userSelected = id;

      if (this.filter.user == "") {
        this.users = [];
      } else {
        if (id == 4) {
          this.loading = true;
          this.$bvModal.show("show_student_search");
        } else if (id == 3) {
          this.loading = true;
          this.$bvModal.show("show_teachers_search");
        }
      }
    },

    getSchoolType() {
      this.loading = true;
      axios
        .get(route("api.get_school_type"))
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        // res.data.data.forEach(element => {
        //   if(element.status == 'active')
        //   this.session_term_id = element.id;
        // });
      });
    },
    openPaginationModal(data, lga_id) {
      this.data = data;
      this.lga_id = lga_id;
      if (this.subject_id != null || this.subject_id != "")
        this.data.subject_id = this.subject_id;

      this.$bvModal.show("show_data");
    },
    // downloadExcel(data, lga_id) {
    //   this.current.type=data.type;
    //   if(data.type=="subject_taught")
    //   this.current.subject_id=data.subject_id;
    //   data.data_id=data.id
    //   data.lga_id=lga_id
    //   data.downloadtype=this.getname()
    //   this.loadingTable=true;
    //   axios({
    //     url: route("datacollection.admin.teachers.get_teachers_excel_data"),
    //     method: 'post',
    //     data: {
    //       school_type_id : this.school_type_id2,
    //       session_term_id:this.session_term_id,...data
    //     },
    //   })
    //   .then(res => {
    //     this.downloadExcel2(data, lga_id, res.data)

    //   }).catch(() => {
    //   this.loadingTable=false;

    //   })
    // },
    // downloadExcel2(data, lga_id, allData) {
    //   this.current.type=data.type;
    //   data.data_id=data.id
    //   data.lga_id=lga_id
    //   data.downloadtype=this.getname()
    //   this.loadingTable=true;
    //   axios({
    //     url: route("datacollection.admin.teachers.build_teachers_excel"),
    //     method: 'post',
    //     data: {
    //       allData,
    //       school_type_id : this.school_type_id2,
    //       session_term_id:this.session_term_id,...data
    //     },
    //     responseType: 'blob',
    //   })
    //   .then(res => {
    //     var fileURL = window.URL.createObjectURL(new Blob([res.data]));
    //     var fileLink = document.createElement('a');

    //     fileLink.href = fileURL;
    //     fileLink.setAttribute('download', 'teachers_details.xlsx');
    //     document.body.appendChild(fileLink);

    //     fileLink.click();
    //     this.downloadLoading = false;
    //   }).finally(() => {
    //   this.loadingTable=false;

    //   })
    // },
    // getSubjectTaughtData(data, lga_id) {
    //   this.current.type=data.type;

    //   this.current.subject_id=this.subject_id;
    //   data.data_id=data.id
    //   data.lga_id=lga_id
    //   data.downloadtype=this.getname()
    //   data.subject_id=this.subject_id
    //   this.loadingTable=true;
    //   axios({
    //     url: route("datacollection.admin.teachers.get_subject_teachers_excel_data"),
    //     method: 'post',
    //     data: {
    //       school_type_id : this.school_type_id2,
    //       session_term_id:this.session_term_id,...data
    //     },
    //   })
    //   .then(res => {
    //     this.downloadSubjectTaughtExcel(data, lga_id, res.data)

    //   }).catch(() => {
    //   this.loadingTable=false;

    //   })
    // },
    // downloadSubjectTaughtExcel(data, lga_id, allData) {
    //   this.current.type=data.type;
    //   data.data_id=data.id
    //   data.lga_id=lga_id
    //   data.downloadtype=this.getname()
    //   this.loadingTable=true;
    //   axios({
    //     url: route("datacollection.admin.teachers.build_teachers_excel"),
    //     method: 'post',
    //     data: {
    //       allData,
    //       school_type_id : this.school_type_id2,
    //       session_term_id:this.session_term_id,...data
    //     },
    //     responseType: 'blob',
    //   })
    //   .then(res => {
    //     var fileURL = window.URL.createObjectURL(new Blob([res.data]));
    //     var fileLink = document.createElement('a');

    //     fileLink.href = fileURL;
    //     fileLink.setAttribute('download', 'teachers_details.xlsx');
    //     document.body.appendChild(fileLink);

    //     fileLink.click();
    //     this.downloadLoading = false;
    //   }).finally(() => {
    //   this.loadingTable=false;

    //   })
    // },

    getChartAnalytics(school_type_id) {
      this.loading2 = true;
      axios
        .post(route("datacollection.admin.teachers.get_teacher_analytics"), {
          school_type_id: school_type_id,
          school_category: this.school_category,
          session_term_id: this.session_term_id,
        })
        .then((res) => {
          // console.log('Teacher analytics', res.data.data);

          this.chartdata.labels = res.data.data.LGA;
          // this.chartdata.datasets[0].label = "TOTAL";
          // this.chartdata.datasets[0].data = res.data.data.TOTAL;
          this.chartdata.datasets[0].label = "MALE";
          this.chartdata.datasets[0].data = res.data.data.MALE;
          this.chartdata.datasets[1].label = "FEMALE";
          this.chartdata.datasets[1].data = res.data.data.FEMALE;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading2 = false;
          this.chatComponentKey += 1;
        });
    },
    getQualifications(school_type_id) {
      axios
        .post(
          route("datacollection.admin.teachers.get_qualification_analytics"),
          {
            school_type_id: school_type_id,
            session_term_id: this.session_term_id,
            school_category: this.school_category,
          }
        )
        .then((res) => {
          this.qualifications = res.data[0];
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.chatComponentKey += 1;
        });
    },
    getQualifications2(school_type_id) {
      axios
        .post(
          route("datacollection.admin.teachers.get_qualification_analytics2"),
          {
            school_type_id: school_type_id,
            session_term_id: this.session_term_id,
            school_category: this.school_category,
          }
        )
        .then((res) => {
          this.qualifications2 = res.data[0];
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.chatComponentKey += 1;
        });
    },
    getQualifications3(school_type_id) {
      axios
        .post(
          route("datacollection.admin.teachers.get_qualification_analytics3"),
          {
            school_type_id: school_type_id,
            session_term_id: this.session_term_id,
            school_category: this.school_category,
          }
        )
        .then((res) => {
          this.qualifications3 = res.data[0];
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.chatComponentKey += 1;
        });
    },
    getQualifications4(school_type_id) {
      axios
        .post(
          route("datacollection.admin.teachers.get_qualification_analytics4"),
          {
            school_type_id: school_type_id,
            session_term_id: this.session_term_id,
            school_category: this.school_category,
          }
        )
        .then((res) => {
          this.qualifications4 = res.data[0];
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.chatComponentKey += 1;
        });
    },
    getTeacherAnalyticsData(school_type_id = null) {
      this.getChartAnalytics(school_type_id);
      this.getQualifications(school_type_id);
      this.getQualifications2(school_type_id);
      this.getQualifications3(school_type_id);
      this.getQualifications4(school_type_id);
    },
    fetchTableAnalytics() {
      if (this.all_core_subjects.length) this.showSubject = true;
      else this.showSubject = true;
      this.loadingTable = true;
      axios
        .post(route("datacollection.admin.teachers.get_table_analytics"), {
          school_type_id: this.school_type_id2,
          core_subjects: this.all_core_subjects,
          session_term_id: this.session_term_id,
          school_category: this.school_category,
        })
        .then((res) => {
          this.allTableAnalytics = res.data.data;
          this.loadingTable = false;
        })
        .catch((err) => {})
        .finally(() => {
          this.loadingTable = false;
        });
    },
    fetchTable2Analytics() {
      this.loadingTable = true;
      axios
        .post(route("datacollection.admin.teachers.get_table_analytics2"), {
          school_type_id: this.school_type_id,
          session_term_id: this.session_term_id,
          subject_id: this.subject_id,
          school_category: this.school_category,
        })
        .then((res) => {
          this.allTableAnalytics2 = res.data.data;
          this.loadingTable = false;
        })
        .catch((err) => {})
        .finally(() => {
          this.loadingTable = false;
        });
    },
    fetchSubject() {
      axios
        .post(route("datacollection.admin.teachers.get_subjects"), {
          school_type_id: this.school_type_id2,
        })
        .then((res) => {
          // console.log('Teacher analytics', res.data.data);

          this.all_subjects = res.data;
          this.all_core_subjects = res.data.filter((el) => el.is_core == "yes");
        })
        .catch((err) => {})
        .finally(() => {
          this.loading2 = false;
        });
    },

    getname() {
      let name = "";
      let type = this.current.type;
      name = type.replace(/[__]/g, " ").toUpperCase();
      name = name.toLowerCase().replace("total", " ").toUpperCase();
      switch (type) {
        case "subject_taught":
          let findSubjectname =
            this.all_subjects.find((el) => el.id == this.current.subject_id)
              .subject_name ?? null;

          name = "Teachers by " + findSubjectname + " Subject taught";
          break;
        case "teaching_male":
          name = "Teaching male";
          break;

        case "teaching_female":
          name = "Teaching female";
          break;
        case "non_teaching_male":
          name = "Non Teaching male";
          break;
        case "non_teaching_female":
          name = "Non Teaching female";
          break;
        case "retired_non_teaching":
          name = "Retired Non Teaching";
          break;
        case "retired_teaching":
          name = "Retired  Teaching";
          break;
        case "nce":
          name = "NCE qualification";
          break;
        case "total_teaching":
          name = " Teaching";
          break;
        case "total_non_teaching":
          name = " Non Teaching";
          break;
        case "total_retired":
          name = " Retired";
          break;

        case "hnd_with_teaching":
          name = "HND with Teaching Qualification";
          break;
        case "bsc_pgd_back":
          name = "B.Sc WITH PGDE OR NCS BACKGROUND";
          break;
        case "bed_stem":
          name = "B.Ed/B.Sc (Ed) (S.T.E.M)";
          break;
        case "bed_without_stem":
          name = "B.Ed/B.Sc (Ed) without (S.T.E.M)";
          break;
        case "med_stem":
          name = "M.ED";
          break;
        case "phd_with_teaching":
          name = "P.HD WITH/WITHOUT TEACHING QUALIFICATION";
          break;

        default:
          break;
      }
      this.current.modal_name = name;
      return name;
    },
    refresh() {
      this.fetchTableAnalytics();
      this.fetchTable2Analytics();
      this.getTeacherAnalyticsData(this.school_type_id);
    },
    refresh2() {
      // this.showSubject=false;
      // this.all_subjects=[];
      // this.all_core_subjects=[];

      if (this.subject_id != "" && this.all_subjects.length) {
        this.showFirstTable = false;
        let s = this.all_subjects.find((el) => el.id == this.subject_id);

        if (s) this.subject_name = s.subject_name;
        this.fetchTable2Analytics();
      } else {
        this.showFirstTable = true;
        this.fetchTableAnalytics();
      }
    },
  },

  mounted() {
    this.getUserType();

    this.session_term_id = this.$page.props.active_session.id;
    this.getSessionTerm();
    this.getSchoolType();
    this.fetchTableAnalytics();
    this.getTeacherAnalyticsData();
  },
};
</script>
  
<style>
#chart-select {
  width: 38% !important;
  margin-left: 20%;
  display: inline;
}
.action_div .dropdown-toggle::after {
  display: none !important;
}
</style>