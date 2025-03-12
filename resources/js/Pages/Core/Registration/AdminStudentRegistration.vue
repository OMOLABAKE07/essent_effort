<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <VueElementLoading
          :active="analyticsLoading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Primary</span>
                  <span class="widget-numbers text-dark">{{
                    student_analytics.total_primary
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_primary_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_primary_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Junior</span>
                  <span class="widget-numbers text-dark">{{
                    student_analytics.total_junior
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_junior_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_junior_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Senior</span>
                  <span class="widget-numbers text-dark">{{
                    student_analytics.total_senior
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_senior_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_senior_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Combined</span>
                  <span class="widget-numbers text-dark">{{
                    student_analytics.total_combine
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_combine_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_combine_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Total</span>
                  <span class="widget-numbers text-dark">{{
                    student_analytics.total
                  }}</span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span
                    >Male -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ student_analytics.total_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
                style="position: relative !important"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Student Registration
              </div>
              <div
                style="position: absolute !important; right: 0px !important"
                class="col-md-3"
                v-if="
                  filters.lga &&
                  filters.school_category &&
                  filters.school_id &&
                  return_to_backend.length
                "
              >
                <!-- ||
                (filters.lga && return_to_backend.length) -->
                <button
                  v-if="this.$page.props.auth.user.user_type_id == 1"
                  @click="downloadExcel"
                  class="btn btn-primary"
                >
                  Download Student Details
                </button>
              </div>
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
              >
                <!-- <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                >
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                </b-dropdown> -->
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session Term</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.session_term_id"
                    >
                      <!-- @change="
                        getPaginatedRegistration(filters);
                        getAnalytics(filters);
                      " -->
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
                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="
                        lgaName = lgas.find(
                          (el) => el.id == filters.lga
                        ).lganame
                      "
                    >
                      <!-- @change="
                        lgaName = lgas.find(
                          (el) => el.id == filters.lga
                        ).lganame;
                        getSchool(filters);
                        getPaginatedRegistration(filters);
                        getAnalytics(filters);
                        getNonPaginatedRegisteredStudents(filters);
                      " -->
                      <option value="">--Choose LGA--</option>
                      <option v-for="lga in lgas" :value="lga.id" :key="lga.id">
                        {{ lga.lganame }}
                      </option>
                    </select>
                  </div>
                </div>
                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School category</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_category"
                    >
                      <!-- @change="
                        getSchool(filters);
                        getPaginatedRegistration(filters);
                        getAnalytics(filters);
                        getNonPaginatedRegisteredStudents(filters);
                      " -->
                      <option value="">--Choose--</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_type"
                      @change="
                        schType = school_type.find(
                          (el) => el.id == filters.school_type
                        ).type;
                        getSchool(filters);
                      "
                    >
                      <!-- @change="
                        schType = school_type.find(
                          (el) => el.id == filters.school_type
                        ).type;
                        getSchool(filters);
                        getPaginatedRegistration(filters);
                        getAnalytics(filters);
                        getNonPaginatedRegisteredStudents(filters);
                      " -->
                      <option value="">--Choose LGA--</option>
                      <option
                        v-for="sch_t in school_type"
                        :value="sch_t.id"
                        :key="sch_t.id"
                      >
                        {{ sch_t.type }}
                      </option>
                    </select>
                  </div>
                </div>

                <div
                  class="col-md-3 mb-2"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <!-- @input="
                      getPaginatedRegistration(filters);
                      getSchoolProgrammes(filters);
                      getAnalytics(filters);
                    " -->
                  <v-select
                    label="school_name"
                    v-model="filters.school_id"
                    :options="schools"
                    @input="getSchoolProgrammes(filters)"
                  ></v-select>
                </div>
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Programme</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.programme_id"
                      @change="getClasses(filters.programme_id)"
                    >
                      <!-- @change="
                        getClasses(filters.programme_id);
                        getNonPaginatedRegisteredStudents(filters);
                        getPaginatedRegistration(filters);
                        getAnalytics(filters);
                      " -->
                      <option value="">--Select Programme--</option>
                      <option
                        v-for="program in school_programmes"
                        :key="program.id"
                        :value="program.id"
                      >
                        {{ program.name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span
                        class="input-group-text"
                        v-if="getClassesLoading == true"
                        ><i class="fa fa-spinner fa-pulse fa-1x"></i
                      ></span>
                      <span class="input-group-text" v-else>Class</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.class_school_id"
                    >
                      <!-- @change=" getPaginatedRegistration(filters);
                      getNonPaginatedRegisteredStudents(filters);
                      getAnalytics(filters); " -->
                      <option value="">--Select Class--</option>
                      <option
                        v-for="cl_sch in class_school"
                        :key="cl_sch.id"
                        :value="cl_sch.id"
                      >
                        {{ cl_sch.name }}{{ cl_sch.armname }}
                      </option>
                    </select>
                  </div>
                </div>
                <div
                  class="col-md-2 mb-2"
                  v-if="
                    userHasPermission(
                      'core.structure.registration.admin.export'
                    )
                  "
                >
                  <b-dropdown
                    no-flip
                    text="Export Data"
                    class="mb-2 mr-2"
                    variant="primary"
                  >
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="excelExport(filters)"
                    >
                      As Excel
                    </button>
                  </b-dropdown>
                </div>
                <div class="col-md-2 mb-2">
                  <button
                    class="btn btn-alternate"
                    v-if="
                      filters.programme_id &&
                      filters.class_school_id &&
                      filters.school_type &&
                      filters.school_category &&
                      filters.lga
                    "
                    @click="
                      getNonPaginatedRegisteredStudents(filters);
                      getPaginatedRegistration(filters);
                      getAnalytics(filters);
                      sbtn = true;
                    "
                  >
                    Fetch
                  </button>
                </div>
                <!-- <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search by name</span>
                    </div>
                  <input type="text" name="" id="" class="form-control" v-model="filters.search"
                      @input="getPaginatedRegistration(filters)">
                  </div>
                </div> -->
              </div>

              <div class="">
                <button
                  v-if="
                    filters.programme_id &&
                    filters.class_school_id &&
                    filters.school_type &&
                    filters.school_category &&
                    filters.lga
                  "
                  @click="printReg"
                  class="btn btn-success float-right px-3 mb-3"
                >
                  Print Class Register
                </button>
                <button
                  v-if="
                    filters.programme_id &&
                    filters.class_school_id &&
                    filters.school_type &&
                    filters.school_category &&
                    filters.lga
                  "
                  @click="downloadReg"
                  class="btn btn-alternate float-right px-3 mr-3 mb-3"
                >
                  Download Class Register
                </button>
                <!-- -->
                <!--&&
                    userHasPermission(
                      'core.structure.registration.admin.view_wassce_list'
                    ) -->
                <a
                  v-if="
                    filters.programme_id &&
                    filters.class_school_id &&
                    filters.school_type &&
                    filters.school_category &&
                    filters.lga &&
                    (filters.school_type == 3 ||
                      filters.school_type == 4 ||
                      filters.school_type == 5) &&
                    userHasPermission(
                      'core.structure.registration.admin.view_wassce_list'
                    )
                  "
                  :href="`/wassce-list/${filters.lga}/${filters.school_category}/${filters.school_type}/${filters.school_id.id}/${filters.session_term_id}`"
                  target="_blank"
                  class="btn btn-primary float-right px-3 mr-3 mb-3"
                  rel="noopener noreferrer"
                >
                  View WASSCE List
                </a>

                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div
                  v-if="
                    filters.programme_id &&
                    filters.class_school_id &&
                    filters.school_type &&
                    filters.school_category &&
                    filters.lga &&
                    sbtn
                  "
                >
                  <div
                    class="table-responsive-sm"
                    v-if="registrations.data.length"
                  >
                    <table
                      class="table table-sm table-striped table-bordered table-hover"
                    >
                      <thead>
                        <tr>
                          <th width="5%">#</th>
                          <th width="45%">Basic Info</th>
                          <th width="45%">School</th>
                          <th width="45%">Registered Subjects</th>
                          <th width="5%">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr
                          v-for="(rg, index) in registrations.data"
                          :key="index"
                        >
                          <td>{{ index + 1 }}</td>
                          <td>
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    width="42"
                                    height="50"
                                    :src="
                                      rg.user.image
                                        ? rg.user.image
                                        : 'https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848'
                                    "
                                    alt=""
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{
                                      rg.user.lname +
                                      " " +
                                      rg.user.fname +
                                      " " +
                                      rg.user.mname
                                    }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ rg.user.email }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ rg.user.sex }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{
                                      rg.class_name + " " + rg.class_desc_name
                                    }}
                                  </div>
                                </div>
                                <div class="widget-content-right">
                                  <div class="badge badge-danger">
                                    {{ rg.user.userid }}
                                  </div>
                                </div>
                              </div>
                            </div>
                          </td>
                          <td>
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    width="42"
                                    height="50"
                                    :src="rg.school.school_logo"
                                    alt=""
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{ rg.school.school_name }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ rg.school.lga.lganame + " LGA" }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ rg.school.school_type.type }}
                                  </div>
                                </div>
                                <div class="widget-content-right">
                                  <div class="badge badge-danger">
                                    {{ rg.school.school_code }}
                                  </div>
                                </div>
                              </div>
                            </div>
                          </td>
                          <td>
                            <span class="font-weight-bold"
                              ><a
                                href="#"
                                @click="
                                  $bvModal.show('registered-courses');
                                  setCurrentStudent(rg);
                                "
                              >
                                {{ rg.subjects.length }}
                              </a></span
                            >
                          </td>
                          <td>
                            <div
                              class="btn-actions-pane-right actions-icon-btn"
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
                                    @click="resetPassword(rg)"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Download</span>
                                  </button>
                                </div>
                              </b-dropdown>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="alert alert-info shadow-sm text-center" v-else>
                    <h4>No records found</h4>
                  </div>
                </div>
                <div class="alert alert-warning text-center" v-else>
                  <i class="fa fa-exclamation-triangle"></i> Kindly use filters
                  to narrow down
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination
                :links="registrations.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>

        <!-- EASY PRINT -->

        <vue-easy-print
          tableShow
          ref="easyPrint"
          v-if="filters.lga && filters.school_category && filters.school_type"
        >
          <div class="reg-table" style="display: none">
            <div class="col-12">
              <div class="container">
                <!-- header begin -->
                <div class="row head-title">
                  <div class="col-sm-12">
                    <h4 class="text-center">OGUN STATE OF NIGERIA</h4>
                  </div>
                </div>

                <div class="row">
                  <div class="col-sm-12 content-with-logo">
                    <h5 class="text-center">
                      <span id="span1" style="font-weight: 700"
                        >MINISTRY OF EDUCATION,</span
                      >
                      <img
                        class="img-flud rounded-circle logo order-sm-1"
                        src="https://res.cloudinary.com/crownbirthltd/image/upload/v1635591356/vuowlqitoazfixtwsbdr.jpg"
                        alt="image"
                      />
                      <span id="span1" style="font-weight: 650"
                        >SCIENCE & TECHNOLOGY ABEOKUTA.</span
                      >
                    </h5>
                  </div>
                </div>
                <!-- header end -->
              </div>
              <div class="text-center mb-4">
                <h5 class="'mt-5">
                  School Class Register for {{ lgaName }} LGA
                </h5>
                <h5 class="'mt-5 text-capitalize">
                  <span class="font-weight-bold">School Category: </span>
                  {{ filters.school_category }}
                </h5>
                <h5 class="'mt-5 text-capitalize">
                  <span class="font-weight-bold">School Type: </span>
                  {{ schType }}
                </h5>
              </div>
              <div class="table-responsive">
                <table
                  class="table table-sm table-striped table-bordered table-hover"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th>Image</th>
                      <th>Student name</th>
                      <th>Student ID</th>
                      <th>Gender</th>
                      <th>Class</th>
                      <th>School</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(stu, index) in all_students" :key="index">
                      <td>{{ index + 1 }}</td>
                      <td class="">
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
                          </div>
                        </div>
                      </td>
                      <td>
                        {{ stu.lname + " " + stu.fname + " " + stu.mname }}
                      </td>
                      <td>
                        {{ stu.userid }}
                      </td>
                      <td>
                        {{ stu.sex }}
                      </td>
                      <td>
                        {{ stu.class_name }}-{{ stu.class_desc_name }} ({{
                          stu.progname
                        }})
                      </td>
                      <td>
                        <p>{{ stu.school_name }}</p>
                        <p>{{ stu.school_code }}</p>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </vue-easy-print>

        <!-- view Registered Courses -->
        <b-modal
          size="lg"
          id="registered-courses"
          hide-footer
          :title="
            'Courses Registered For ' +
            currentStudentFullame +
            ' ' +
            '(' +
            currentStudentUserId +
            ')'
          "
          @deleted="currentStudent"
        >
          <registered-courses
            :my_modal="this.$bvModal"
            :currentStudent="currentStudent"
          />
        </b-modal>
      </div>
    </transition>
  </div>
</template>

<script>
import vueEasyPrint from "vue-easy-print";
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import PrintHeader from "@/Pages/Result/Reportsheet/ResultTemplates/Partials/PrintHeaderInfo";

import vSelect from "vue-select";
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
import registeredCourses from "./Registered-Courses";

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
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    "v-select": vSelect,
    VueElementLoading,
    vueEasyPrint,
    PrintHeader,
    "registered-courses": registeredCourses,
  },
  data() {
    return {
      session_term: {},
      student_analytics: [],
      heading: "Student's Registration",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      registrations: { data: [] },
      user_types: {},
      school_type: {},
      schType: {},
      schools: [],
      lgaName: "",
      filters: {
        programme_id: "",
      },
      school_id: this.$page.props.auth.school.id,
      loading: false,
      password: "",
      sts: false,
      getClassesLoading: false,
      lgas: "",
      counts: {},
      analyticsData: {},
      teacher_analytics: {},
      analyticsLoading: false,
      school_programmes: {},
      class_school: {},
      all_students: [],
      return_to_backend: {},
      school_id: this.$page.props.auth.school.id,
      currentStudentFullame: {},
      currentStudentUserId: {},
      currentStudent: {},
      sbtn: false,
    };
  },
  methods: {
    downloadExcel() {
      this.loading = true;
      if (this.$page.props.auth.user.user_type_id == 3) {
        this.filters.school_id = this.schoolId;
      }
      axios({
        url: "/students/download_student_details",
        method: "post",
        data: {
          filters: this.filters,
          backend_data: this.return_to_backend,
        },
        responseType: "blob",
      }).then((res) => {
        var fileURL = window.URL.createObjectURL(new Blob([res.data]));
        var fileLink = document.createElement("a");

        fileLink.href = fileURL;
        fileLink.setAttribute("download", "student_details.xlsx");
        document.body.appendChild(fileLink);

        fileLink.click();
        this.loading = false;
      });
    },
    printReg() {
      this.$refs.easyPrint.print();
    },
    getAnalytics(filt = null) {
      this.analyticsLoading = true;
      axios
        .post(this.route("core.structure.registration.reg_analytics"), {
          filters: filt,
        })
        .then((res) => {
          this.student_analytics = res.data.data;
          this.analyticsLoading = false;
        })
        .catch((err) => {
          this.analyticsLoading = false;
        })
        .finally(() => {
          this.loading = false;
          this.analyticsLoading = false;
        });
    },
    getSessionTerm() {
      let url = this.route("api.get_session_term");
      axios.get(url).then((res) => {
        this.session_term = res.data.data;
        res.data.data.forEach((element) => {
          if (element.status == "active")
            this.filters.session_term_id = element.id;
        });
      });
    },
    getNonPaginatedRegisteredStudents(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("core.structure.registration.registered_student");
      axios
        .post(uri, { filters: filters, not_paginated: true, fromSpa: true })
        .then((res) => {
          this.loading = false;
          this.all_students = res.data.data;
          this.return_to_backend = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    getPaginatedRegistration(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.structure.registration.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.registrations = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    downloadReg() {},
    getClasses() {
      this.getClassesLoading = true;

      let url = this.route("api.get_school_classes", {
        programme_id: this.filters.programme_id,
        school_id: this.filters.school_id,
      });
      axios
        .get(url)
        .then((res) => {
          this.class_school = res.data.data;
          this.getClassesLoading = false;
        })
        .catch((err) => {
          this.getClassesLoading = false;
        });
    },
    showSch(data) {
      this.sch_n = data.name;
      this.filters.school_id = data.id;
      this.sts = true;
      this.getPaginatedRegistration(this.filters);
    },
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
      });
    },
    reset() {
      this.filters.school_id = null;
      this.sts = false;
      this.getPaginatedRegistration(this.filters);
    },
    getSchoolProgrammes(filters) {
      let url = this.route("api.school_programme", {
        school_id: filters.school_id,
      });
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
      });
    },
    getSchool(filters = null) {
      this.loading = true;
      let uri = this.route("core.structure.school.get");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getNextPage(k) {
      this.getPaginatedRegistration(this.filters, k);
    },

    excelExport(filters) {
      this.loading = false;
      axios
        .get(
          this.route("core.structure.registration.export_to_excel", {
            filters: filters,
          }),
          {
            headers: {
              "Content-Disposition": "attachment; filename=template.xlsx",
              "Content-Type":
                "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet",
            },
            responseType: "arraybuffer",
          }
        )
        .then((response) => {
          const url = window.URL.createObjectURL(new Blob([response.data]));
          const link = document.createElement("a");
          link.href = url;
          link.setAttribute("download", "Register Student List" + ".xlsx");
          document.body.appendChild(link);
          link.click();
        })
        .catch((err) => {
          // console.log(err);
        })
        .finally(() => {
          this.loading = false;
        });
    },

    setCurrentStudent(data) {
      this.currentStudentFullame = data.user.lname + " " + data.user.fname;
      this.currentStudentUserId = data.user.userid;
      this.currentStudent = data;
    },
  },
  computed: {},
  mounted() {
    this.getSchoolType();
    // this.getPaginatedRegistration();
    this.fetchMoestLgas();
    this.getSessionTerm();
    // this.getSchoolProgrammes();
    // this.getAnalytics(this.filters);
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
/* .logo{width: 80px;}

  .head-title h4{ font-weight: 800; }
        .content-with-logo{margin-left: 40px; }
     @media Print {
    .reg-table {
      display: block !important;
    }
  } */
</style>
