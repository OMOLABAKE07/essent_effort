<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="row">
        <div class="col">
          <VueElementLoading
            :active="analytics_loading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    Registration Public
                  </div>
                </div>
                <span class="text-success"
                  >Registered Schools
                  {{
                    school_analytics.registeredSchoolCountPublic &&
                    school_analytics.registeredSchoolCountPublic.toLocaleString()
                  }}
                  out of
                  {{
                    school_analytics.expectedSchoolCountPublic &&
                    school_analytics.expectedSchoolCountPublic.toLocaleString()
                  }}</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(
                          school_analytics.expectedSchoolCountPublic,
                          school_analytics.registeredSchoolCountPublic
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(
                            school_analytics.expectedSchoolCountPublic,
                            school_analytics.registeredSchoolCountPublic
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(
                            school_analytics.expectedSchoolCountPublic,
                            school_analytics.registeredSchoolCountPublic
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <span class="text-success"
                  >Registered Student
                  {{
                    school_analytics.registeredStudentCountPublic &&
                    school_analytics.registeredStudentCountPublic.toLocaleString()
                  }}
                  out of
                  {{
                    school_analytics.expectedStudentCountPublic &&
                    school_analytics.expectedStudentCountPublic.toLocaleString()
                  }}
                </span>
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(
                          school_analytics.expectedStudentCountPublic,
                          school_analytics.registeredStudentCountPublic
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(
                            school_analytics.expectedStudentCountPublic,
                            school_analytics.registeredStudentCountPublic
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(
                            school_analytics.expectedStudentCountPublic,
                            school_analytics.registeredStudentCountPublic
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <!-- <div class="widget-content-left fsize-1">
                            <div class="text-muted text-center opacity-6">{{ analytic.school_type_count }} Classes</div>
                        </div> -->
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <VueElementLoading
            :active="analytics_loading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    Registration Private
                  </div>
                </div>
                <span class="text-success"
                  >Registered Schools
                  {{
                    school_analytics.registeredSchoolCountPrivate &&
                    school_analytics.registeredSchoolCountPrivate.toLocaleString()
                  }}
                  out of
                  {{
                    school_analytics.expectedSchoolCountPrivate &&
                    school_analytics.expectedSchoolCountPrivate.toLocaleString()
                  }}</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(
                          school_analytics.expectedSchoolCountPrivate,
                          school_analytics.registeredSchoolCountPrivate
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(
                            school_analytics.expectedSchoolCountPrivate,
                            school_analytics.registeredSchoolCountPrivate
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(
                            school_analytics.expectedSchoolCountPrivate,
                            school_analytics.registeredSchoolCountPrivate
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <span class="text-success"
                  >Registered Student
                  {{
                    school_analytics.registeredStudentCountPrivate &&
                    school_analytics.registeredStudentCountPrivate.toLocaleString()
                  }}
                  out of
                  {{
                    school_analytics.expectedStudentCountPrivate &&
                    school_analytics.expectedStudentCountPrivate.toLocaleString()
                  }}</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(
                          school_analytics.expectedStudentCountPrivate,
                          school_analytics.registeredStudentCountPrivate
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(
                            school_analytics.expectedStudentCountPrivate,
                            school_analytics.registeredStudentCountPrivate
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(
                            school_analytics.expectedStudentCountPrivate,
                            school_analytics.registeredStudentCountPrivate
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <!-- <div class="widget-content-left fsize-1">
                            <div class="text-muted text-center opacity-6">{{ analytic.school_type_count }} Classes</div>
                        </div> -->
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <VueElementLoading
            :active="analytics_loading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    C.A.S Public
                  </div>
                </div>
                <span class="text-success">
                  Schools
                  {{
                    school_analytics.uploadedCasSchoolPublic &&
                    school_analytics.uploadedCasSchoolPublic.toLocaleString()
                  }}
                  out of
                  {{
                    school_analytics.expectedSchoolCountPublic &&
                    school_analytics.expectedSchoolCountPublic.toLocaleString()
                  }}</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(
                          school_analytics.expectedSchoolCountPublic,
                          school_analytics.uploadedCasSchoolPublic
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(
                            school_analytics.expectedSchoolCountPublic,
                            school_analytics.uploadedCasSchoolPublic
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(
                            school_analytics.expectedSchoolCountPublic,
                            school_analytics.uploadedCasSchoolPublic
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <span class="text-success">
                  Student
                  {{
                    school_analytics.registeredCasStudentPrivate &&
                    school_analytics.registeredCasStudentPrivate.toLocaleString()
                  }}
                  out of
                  {{
                    school_analytics.expectedCasStudentPrivate &&
                    school_analytics.expectedCasStudentPrivate.toLocaleString()
                  }}</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(
                          school_analytics.expectedCasStudentPrivate,
                          school_analytics.registeredCasStudentPrivate
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(
                            school_analytics.expectedCasStudentPrivate,
                            school_analytics.registeredCasStudentPrivate
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(
                            school_analytics.expectedCasStudentPrivate,
                            school_analytics.registeredCasStudentPrivate
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <!-- <div class="widget-content-left fsize-1">
                            <div class="text-muted text-center opacity-6">{{ analytic.school_type_count }} Classes</div>
                        </div> -->
              </div>
            </div>
          </div>
        </div>
        <div class="col">
          <VueElementLoading
            :active="analytics_loading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <div
            class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
          >
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left fsize-1">
                  <div class="text-muted text-center opacity-6">
                    C.A.S Private
                  </div>
                </div>
                <span class="text-success">
                  Schools
                  {{
                    school_analytics.uploadedCasSchoolPrivate &&
                    school_analytics.uploadedCasSchoolPrivate.toLocaleString()
                  }}
                  out of
                  {{
                    school_analytics.expectedSchoolCountPrivate &&
                    school_analytics.expectedSchoolCountPrivate.toLocaleString()
                  }}</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(
                          school_analytics.expectedSchoolCountPrivate,
                          school_analytics.uploadedCasSchoolPrivate
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(
                            school_analytics.expectedSchoolCountPrivate,
                            school_analytics.uploadedCasSchoolPrivate
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(
                            school_analytics.expectedSchoolCountPrivate,
                            school_analytics.uploadedCasSchoolPrivate
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <span class="text-success">
                  Students
                  {{
                    school_analytics.registeredCasStudentPublic &&
                    school_analytics.registeredCasStudentPublic.toLocaleString()
                  }}
                  out of
                  {{
                    school_analytics.expectedCasStudentPublic &&
                    school_analytics.expectedCasStudentPublic.toLocaleString()
                  }}</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-3 text-danger">
                      {{
                        calculateTot(
                          school_analytics.expectedCasStudentPublic,
                          school_analytics.registeredCasStudentPublic
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-danger"
                        role="progressbar"
                        :aria-valuenow="
                          calculateTot(
                            school_analytics.expectedCasStudentPublic,
                            school_analytics.registeredCasStudentPublic
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculateTot(
                            school_analytics.expectedCasStudentPublic,
                            school_analytics.registeredCasStudentPublic
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <!-- <div class="widget-content-left fsize-1">
                            <div class="text-muted text-center opacity-6">{{ analytic.school_type_count }} Classes</div>
                        </div> -->
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-12 col-lg-12 col-xl-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon pe-7s-user mr-3 text-muted opacity-6">
                </i>
                All Schools
              </div>

              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn mt-1"
              >
                <!-- <button class="btn btn-success mr-3" @click="exportList">
                  <i class="pe-7s-cloud-download mr-2"></i>
                  Export List
                </button>
                <button class="btn btn-alternate mr-3" @click="printPage()">
                  <i class="pe-7s-print mr-2"></i>
                  Print List
                </button>
                <button
                  class="btn btn-info mr-3"
                  @click="generateNumber"
                  :disabled="downloadLoading == true"
                >
                  <i class="pe-7s-generate"></i>
                  Generate Student No.
                </button> -->
              </div>
            </div>
            <div class="row mb-3 px-4">
              <div class="col-md-3 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Admissions</span>
                  </div>
                  <select
                    class="form-control custom"
                    v-model="filter.admission"
                    @change="
                      getSchoolsData();
                      getAnalytics();
                    "
                  >
                    <option value="">--select admission--</option>
                    <option
                      v-for="(adm, i) in bece_admissions"
                      :key="i"
                      :value="adm.id"
                    >
                      {{ adm.session.session_name + "|" + adm.admission_name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-3 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">L.G.A</span>
                  </div>
                  <select
                    name=""
                    id=""
                    class="form-control custom-select"
                    v-model="filter.lgaId"
                    @change="
                      getSchoolsData();
                      getAnalytics();
                    "
                  >
                    <option value="">--Select Admission--</option>
                    <option
                      v-for="lga in ogunLgas"
                      :key="lga.id"
                      :value="lga.id"
                    >
                      {{ lga.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-3 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Type</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filter.school_category"
                    @change="
                      getSchoolsData();
                      getAnalytics();
                    "
                  >
                    <option value="">-- choose category --</option>
                    <option value="private">Private</option>
                    <option value="public">Public</option>
                  </select>
                </div>
              </div>

              <!-- <div class="col-md-4 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filter.schId"
                  >
                    <option value="">--Select School--</option>
                    <option
                      v-for="sch in schools"
                      :key="sch.id"
                      :value="sch.id"
                    >
                      {{ sch.school_name }}
                    </option>
                  </select>
                </div>
              </div> -->

              <div class="col-md-3 my-4">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Search</span>
                  </div>
                  <input
                    type="text"
                    v-model="filter.search"
                    class="form-control"
                    @keyup.enter="searchApplicant"
                    placeholder="Search by Name or Form Number."
                  />
                  <div class="input-group-append pointer">
                    <span
                      class="input-group-text btn btn-primary"
                      @click="getSchoolsData()"
                      >Search</span
                    >
                  </div>
                </div>
              </div>
            </div>
            <div class="scroll-area-lg">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <table
                class="align-middle mb-0 table table-borderless table-striped table-hover"
              >
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">School Info.</th>
                    <th class="text-center">Student Count</th>
                    <th class="text-center">Uploaded CAS Count</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(dt, index) in schools_data.data" :key="index">
                    <td>{{ index + 1 }}</td>
                    <td class="text-muted">
                      <div class="widget-content p-0">
                        <div class="widget-content-wrapper">
                          <div class="widget-content-left mr-3">
                            <img
                              width="42"
                              height="50"
                              :src="dt.school_logo"
                              alt=""
                              class="rounded"
                            />
                          </div>
                          <div class="widget-content-left">
                            <div class="widget-heading">
                              {{ dt.school_name }} {{ dt.lganame }}
                            </div>
                            <div class="widget-subheading">
                              {{ dt.type }} ({{ dt.school_category }})
                            </div>
                            <div
                              class="widget-subheading"
                              v-if="dt.school_category == 'private'"
                            >
                              <span v-if="dt.school_abbreviation !== null">
                                <a
                                  target="_blank"
                                  :href="`http://${dt.school_abbreviation}.moest.ogunstate.gov.ng/`"
                                  >{{
                                    dt.school_abbreviation
                                  }}.moest.ogunstate.gov.ng</a
                                >
                              </span>
                              <button
                                @click="
                                  current = dt;
                                  $bvModal.show('abbreviation_form');
                                "
                                v-else
                                class="badge badge-dark"
                                style="background-color: #000000 !important"
                              >
                                Create Moest Profile
                              </button>
                            </div>
                          </div>
                          <div class="widget-content-right">
                            <div
                              class="badge badge-danger"
                              v-if="dt.school_code"
                            >
                              {{ dt.school_code }}
                            </div>
                            <br />
                            <div
                              v-if="
                                dt.school_category == 'private' &&
                                dt.school_type_id == 1
                              "
                              class="mt-2 badge"
                              :class="{
                                'badge-warning':
                                  dt.approval_status == 'ineligible',
                                'badge-success':
                                  dt.approval_status == 'eligible',
                              }"
                            >
                              {{
                                dt.approval_status == "eligible"
                                  ? "Eligible for placement"
                                  : "Not eligible for placement"
                              }}
                            </div>
                            <div
                              class="widget-content-left"
                              v-if="dt.longitude && dt.latitude"
                            >
                              <inertia-link :href="'/location/' + dt.schid">
                                <span
                                  class="fa fa-map-marker fa-2x"
                                  title="View Location Google Map"
                                ></span>
                              </inertia-link>
                            </div>
                            <!-- <div
                                v-if="
                                  dt.school_category == 'private' &&
                                  dt.school_type_id == 1
                                "
                                class="mt-2 badge"
                                :class="{
                                  'badge-warning':
                                    dt.school_approval_status == 'Under Review',
                                  'badge-success':
                                    dt.school_approval_status == 'Approved',
                                  'badge-danger':
                                    dt.school_approval_status == 'Unapproved',
                                }"
                              >
                                {{
                                    dt.school_approval_status == "Approved"
                                    ? "Approved":
                                    dt.school_approval_status == "Unapproved"
                                    ? "Unapproved":
                                    dt.school_approval_status == "Under Review"
                                    ? "Under Review":''
                                }}
                              </div> -->
                          </div>
                        </div>
                      </div>
                    </td>

                    <td class="text-center">
                      <span v-if="dt.student_count">
                        {{ dt.student_count }}
                      </span>
                      <span class="alert alert-danger" v-else>
                        Yet to Register Students
                      </span>
                    </td>
                    <td class="text-center">
                      {{ dt.uploaded_count }}
                    </td>
                    <td class="text-center">
                      <div class="btn-actions-pane-right actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content"
                            ><font-awesome-icon icon="th"
                          /></span>
                          <div>
                            <button
                              v-if="dt.student_count"
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              @click="viewStudents(dt.id)"
                            >
                              <i class="dropdown-icon lnr-trash"> </i
                              ><span>View Student</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click="
                                setCurrent(dt);
                                $bvModal.show('school-admin');
                              "
                            >
                              <i class="dropdown-icon lnr-inbox"> </i
                              ><span>Login As</span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="applicants.data == ''">
                    <td colspan="8">
                      <div class="col-12 alert alert-warning text-center">
                        <h5>No Record Found</h5>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="card-footer d-block">
              <pagination
                :links="schools_data.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>

            <!-- ** Print Area Div -->
            <!-- <div id="printArea" class="px-4" style="display: none">
              <div class="row pt-3 mb-5">
                <div class="col-sm-1">
                  <div class="logo">
                    <img
                      src="https://ogsera.ogunstate.gov.ng/assets/web_assets/img/Ogun.png"
                      alt=""
                      height="100px"
                    />
                  </div>
                </div>
                <div class="col-sm-11">
                  <div class="first-text text-center mt-3">
                    <h3 style="color: green; font-weight: bold">
                      MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY, OGUN STATE
                    </h3>
                    <p class="others">
                      COMMON ENTRANCE EXAMINATION APPLICANTS FOR
                      {{ $page.props.active_session.session_name }} ACADEMIC
                      SESSION
                    </p>
                  </div>
                </div>
              </div>
              <table
                class="
                  align-middle
                  table table-borderless table-striped table-hover
                "
              >
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Registration No.</th>
                    <th class="text-center">Student No.</th>
                    <th class="text-center">Full Name (Gender)</th>
                    <th class="text-center">School</th>
                    <th class="text-center">L.G.A</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(app, index) in applicant_print" :key="index">
                    <td class="text-center text-muted">{{ index + 1 }}</td>
                    <td class="text-center">{{ dt.form_number }}</td>
                    <td class="text-center">
                      {{
                        dt.applicant_number == null
                          ? "-"
                          : dt.applicant_number
                      }}
                    </td>
                    <td class="text-center">
                      {{ dt.app_lname }} {{ dt.app_fname }}
                      {{ dt.app_mname }} &nbsp; ({{
                        dt.app_gender == "Male" ? "M" : "F"
                      }})
                    </td>
                    <td class="text-center">
                      {{ dt.school_name }}
                    </td>
                    <td class="text-center">
                      {{ dt.lganame }}
                    </td>
                  </tr>
                </tbody>
              </table>
            </div> -->
            <!-- ** End of Print Area Div -->

            <b-modal
              id="view-Students"
              size="md"
              hide-footer
              title="Manage Admission payments"
            >
              <div class="scroll-area-lg">
                <table
                  class="align-middle mb-0 table table-borderless table-striped table-hover"
                >
                  <thead>
                    <tr>
                      <th class="text-center">#</th>
                      <th class="text-center">Student Info.</th>

                      <!-- <th class="text-center">Action</th> -->
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(dt, index) in students.data" :key="index">
                      <td>{{ index + 1 }}</td>
                      <td class="text-muted">
                        <div class="widget-content p-0">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="dt.image"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ dt.lname }} {{ dt.fname }} {{ dt.mname }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ dt.userid }}
                              </div>
                              <br />
                            </div>
                          </div>
                        </div>
                      </td>
                      <!-- <td class="text-center">
                      <div class="btn-actions-pane-right actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content"
                            ><font-awesome-icon icon="th"
                          /></span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                            >
                              <i class="dropdown-icon lnr-trash"> </i
                              ><span>View Student</span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td> -->
                    </tr>
                    <tr v-if="students.data == ''">
                      <td colspan="8">
                        <div class="col-12 alert alert-warning text-center">
                          <h5>No Record Found</h5>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>

              <div class="card-footer d-block">
                <pagination
                  :links="students.links"
                  v-on:fetchDataFrom="getNextPage($event)"
                ></pagination>
              </div>
            </b-modal>

            <b-modal
              id="school-admin"
              hide-footer
              title="Manage School Admin"
              size="lg"
            >
              <SchoolAdminUser
                :my_modal="this.$bvModal"
                :school="current"
                @school-admin-detached="getSchoolsData"
              />
            </b-modal>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle.vue";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Sparkline from "vue-sparklines";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import SchoolAdminUser from "../../../../Core/Structure/School/Admin/Index.vue";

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
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,
    SchoolAdminUser,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "BECE Registration Report",
    subheading: "",
    icon: "pe-7s-graph icon-gradient bg-ripe-malin",
    loading: true,
    downloadLoading: false,
    analytics_loading: true,
    applicants: {},
    schools_data: {},
    schools: {},
    ogunLgas: {},
    current: {},
    bece_subjects: {},
    currentApplicantData: [],
    bece_admissions: {},
    school_analytics: {},
    admission: {},
    students: {},
    applicant_print: {},
    school_type: {},
    filter: {
      lgaId: "",
      search: "",
      schId: "",
      lga: "",
    },
  }),
  methods: {
    fetchOgunLga() {
      axios
        .get("/api/moest/lgas")
        .then((res) => {
          this.ogunLgas = res.data;
          this.filter.lgaId = this.ogunLgas[0].id;
          this.getActiveAdmissions();
        })
        .catch((err) => {});
    },
    setCurrent(cur) {
      this.current = cur;
    },
    getActiveAdmissions() {
      let url = this.route("admission.getBeceAdmissions");
      axios.get(url).then((res) => {
        this.bece_admissions = res.data;
        var adm = this.bece_admissions.filter(function (ele) {
          return (ele.status = "active");
        });
        this.filter.admission = adm[0].id;
        this.getAnalytics();
        this.getSchoolsData();
      });
    },

    // getCasCount(subject_id, school_id){
    //   let url = this.route('learners_enrollment.bece.admin.report.registration.getCasCount');
    //     axios.post(url, {subject_id,school_id})
    //     .then((res) => {
    //         return  res.data
    //     })
    // },

    setApplicant(data) {
      this.currentApplicantData = data;
    },
    getAnalytics() {
      this.analytics_loading = true;
      this.filter.lga = this.filter.lgaId;
      var url = route(
        "learners_enrollment.bece.admin.report.registration.analytics"
      );
      axios
        .post(url, this.filter)
        .then((res) => {
          this.school_analytics = res.data;
        })
        .catch((err) => {
          this.analytics_loading = false;
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.analytics_loading = false;
        });
    },

    getNextPage(k) {
      this.getSchoolsData(this.filters, k);
    },

    getSchoolsData(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.bece.admin.report.registration.schools_data"
          );
      axios
        .post(uri, this.filter)
        .then((res) => {
          this.schools_data = res.data;
        })
        .catch((err) => {
          this.loading = false;
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    viewStudents(school_id = null, url = false) {
      this.filter.school_id = school_id;
      this.loading = true;
      let uri = url
        ? url
        : this.route(
            "learners_enrollment.bece.admin.report.registration.view_students"
          );
      axios
        .post(uri, this.filter)
        .then((res) => {
          this.students = res.data;
          this.$bvModal.show("view-Students");
        })
        .catch((err) => {
          this.loading = false;
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    doLoginAs(rec) {
      this.$swal({
        icon: "info",
        title: "Login As " + rec.lname,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: rec,
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    printPage() {
      this.$htmlToPaper("printArea");
    },

    exportList() {
      this.loading = true;
      axios({
        url: route("ce.admin.applicants.report.export"),
        method: "post",
        data: {
          applicantData: this.applicant_print,
          session: this.$page.props.active_session.session_name,
        },
        responseType: "blob",
      })
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session_name +
              "_CE_applicants_list.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .finally(() => {
          this.loading = false;
        });
    },

    calculateTot(sch, param2) {
      var tot = Math.floor(Math.round((param2 / sch) * 100));
      return tot;
    },

    //  getSchoolType() {
    //   var url = this.route("core.structure.school.type");
    //   axios
    //     .get(url)
    //     .then((res) => {
    //       this.school_type = res.data.data;
    //     })
    //     .catch((err) => {});
    // },
  },
  mounted() {
    this.fetchOgunLga();
    // this.getSchoolType();
    // this.fetchCELgaApplicantsPrint();
  },
  updated() {
    // this.$nextTick(() => {
    //   this.$refs.myElements.forEach((element) => {
    //   return 30;
    //     // Call your function here
    //   });
    // });
  },
  watch: {
    "filter.lgaId": function () {
      this.getAnalytics(this.filter);
      // this.fetchCELgaApplicantsPrint();
    },
  },
};
</script>

<style scoped>
.widget-chart {
  text-align: center;
  padding: 1.5rem !important;
  position: relative;
}
.widget-chart2 .widget-chart-flex .widget-numbers {
  font-weight: 400 !important;
}

.widget-chart2 .widget-chart-flex .widget-title {
  font-size: 1rem !important;
}

.widget-chart2 .widget-chart-flex .widget-subtitle {
  font-size: 1rem !important;
  line-height: 1.75;
}

.widget-chart .widget-numbers {
  font-weight: 700 !important;
  font-size: 1rem !important;
  display: block;
  line-height: 1;
  margin: 0.4rem auto;
}
.pointer {
  cursor: pointer;
}
</style>