<template>
  <div>
    <div class="row">
      <VueElementLoading
        :active="analyticsLoading"
        spinner="line-scale"
        color="var(--primary)"
      />

      <div class="col-md-6">
        <div
          class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
        >
          <div class="widget-content p-0 w-100">
            <div class="widget-content-outer">
              <div class="widget-content-left fsize-1">
                <div class="text-muted text-center opacity-6">
                  <strong class="text-dark">Public Schools</strong>
                </div>
              </div>
              <span class="text-dark"
                >Placement: (
                <strong
                  >{{
                    Number(analytics.public_primary_placed).toLocaleString()
                  }}
                  Learners</strong
                >
                )</span
              >
              <div class="widget-content-wrapper">
                <div class="widget-content-left pr-2 fsize-1">
                  <div class="widget-numbers mt-0 fsize-3 text-success">
                    {{
                      calculatePercentage(
                        analytics.public_primary_placed,
                        analytics.public_primary_quota
                      )
                    }}%
                  </div>
                </div>
                <div class="widget-content-right w-100">
                  <div class="progress-bar-xs progress">
                    <div
                      class="progress-bar bg-success"
                      role="progressbar"
                      :aria-valuenow="
                        calculatePercentage(
                          analytics.public_primary_placed,
                          analytics.public_primary_quota
                        ) + '%'
                      "
                      aria-valuemin="0"
                      aria-valuemax="100"
                      :style="
                        'width:' +
                        calculatePercentage(
                          analytics.public_primary_placed,
                          analytics.public_primary_quota
                        ) +
                        '%'
                      "
                    ></div>
                  </div>
                </div>
              </div>
              <div class="widget-content-left fsize-1">
                <div class="text-muted text-center opacity-6">
                  <span class="text-dark">
                    <strong
                      >Quota : (
                      {{
                        Number(analytics.public_primary_quota).toLocaleString()
                      }}
                      )</strong
                    >
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div
          class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card"
        >
          <div class="widget-content p-0 w-100">
            <div class="widget-content-outer">
              <div class="widget-content-left fsize-1">
                <div class="text-muted text-center opacity-6">
                  <strong class="text-dark">Private Schools</strong>
                </div>
              </div>
              <span class="text-dark"
                >Placement: (
                <strong
                  >{{
                    Number(analytics.private_primary_placed).toLocaleString()
                  }}
                  Learners</strong
                >
                )</span
              >
              <div class="widget-content-wrapper">
                <div class="widget-content-left pr-2 fsize-1">
                  <div class="widget-numbers mt-0 fsize-3 text-success">
                    {{
                      calculatePercentage(
                        analytics.private_primary_placed,
                        analytics.private_primary_quota
                      )
                    }}%
                  </div>
                </div>
                <div class="widget-content-right w-100">
                  <div class="progress-bar-xs progress">
                    <div
                      class="progress-bar bg-success"
                      role="progressbar"
                      :aria-valuenow="
                        calculatePercentage(
                          analytics.private_primary_placed,
                          analytics.private_primary_quota
                        ) + '%'
                      "
                      aria-valuemin="0"
                      aria-valuemax="100"
                      :style="
                        'width:' +
                        calculatePercentage(
                          analytics.private_primary_placed,
                          analytics.private_primary_quota
                        ) +
                        '%'
                      "
                    ></div>
                  </div>
                </div>
              </div>
              <div class="widget-content-left fsize-1">
                <div class="text-muted text-center opacity-6">
                  <span class="text-dark">
                    <strong
                      >Quota : (
                      {{
                        Number(analytics.private_primary_quota).toLocaleString()
                      }}
                      )</strong
                    >
                  </span>
                </div>
              </div>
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
              <i
                class="header-icon lnr-apartment mr-3 text-muted opacity-6"
              ></i>
              School Quota Information

              <span class="position-absolute" style="right: 1%">
                <button class="btn btn-primary" @click="print2">
                  <i class="fa fa-print"></i> Print
                </button>
              </span>
            </div>
          </div>
          <div class="card-body">
            <div class="row mb-3 px-4 my-4">
              <div class="col-md-3 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Sessions</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.session_id"
                    @change="
                      getPaginatedSchools(filters);
                      getSchoolQuotaAnalytics(filters);
                    "
                  >
                    <option value="">--Choose LGA--</option>
                    <option v-for="se in sessions" :value="se.id" :key="se.id">
                      {{ se.session_name }}
                    </option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">LGA</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.lga"
                    @change="
                      getPaginatedSchools(filters);
                      getSchoolQuotaAnalytics(filters);
                    "
                  >
                    <option value="">-- choose one --</option>
                    <option
                      v-for="(lg, index) in localGovt"
                      :key="index"
                      :value="lg.id"
                    >
                      {{ lg.lganame }}
                    </option>
                  </select>
                </div>
              </div>
              <!--  -->
              <!-- <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Type</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.school_type_id"
                    @change="
                       getPaginatedSchools(filters); getSchoolQuotaAnalytics(filters);
                    "
                  >
                    <option value="">-- choose type --</option>
                    <option
                      v-for="(typ, index) in school_type"
                      :key="index"
                      :value="typ.id"
                    >
                      {{ typ.type }}
                    </option>
                  </select>
                </div>
              </div> -->
              <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">School Cat.</span>
                  </div>
                  <select
                    class="form-control custom-select"
                    v-model="filters.school_category"
                    @change="
                      getPaginatedSchools(filters);
                      getSchoolQuotaAnalytics(filters);
                    "
                  >
                    <option value="">-- choose type --</option>
                    <option value="public">Public</option>
                    <option value="aprivate">A.Private</option>
                    <option value="uprivate">U.Private</option>
                  </select>
                </div>
              </div>

              <!--  -->
              <div class="col-md-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Search School</span>
                  </div>
                  <input
                    type="text"
                    v-model="filters.search"
                    class="form-control"
                    id=""
                    @keyup="
                      getPaginatedSchools(filters);
                      getSchoolQuotaAnalytics(filters);
                    "
                    placeholder="Search by school name"
                  />
                </div>
              </div>
            </div>
            <div class="table-responsive-sm">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <table
                class="align-middle my-3 table table-borderless table-striped table-hover m-2"
                v-if="schools.data.length"
              >
                <thead>
                  <tr>
                    <th width="5%">#</th>
                    <th width="40%">School Details</th>
                    <th width="35%" class="text-center">Quota Info</th>
                    <th width="5%">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(dt, index) in schools.data" :key="index">
                    <td class="text-muted">{{ index + 1 }}</td>
                    <td>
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
                              {{ dt.school_name }}
                              {{ dt.lga && dt.lga.lganame }}
                            </div>
                            <div class="widget-subheading">
                              {{ dt.school_category }} ({{
                                dt.school_category
                              }})
                            </div>
                          </div>
                          <div class="widget-content-right">
                            <div class="badge badge-danger">
                              {{ dt.school_code }}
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
                          </div>
                        </div>
                      </div>
                    </td>

                    <td class="text-center">
                      <div class="d-flex justify-content-between">
                        <div class="">
                          Quota:
                          <p>
                            <span class="badge badge-success">{{
                              dt.quota
                            }}</span>
                          </p>
                        </div>
                        <div class="">
                          Student Placed:
                          <p>
                            <span class="badge badge-secondary">{{
                              dt.studentPlaced
                            }}</span>
                          </p>
                        </div>
                        <div class="">
                          Quota Left:
                          <p>
                            <span class="badge badge-danger">{{
                              Number(dt.quota) - Number(dt.studentPlaced)
                            }}</span>
                          </p>
                        </div>
                      </div>
                    </td>
                    <td class="">
                      <div class="btn-actions-pane-right actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <font-awesome-icon icon="th" />
                          </span>
                          <div v-if="Number(dt.studentPlaced) > 0">
                            <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              @click="
                                $bvModal.show('showStudents'),
                                  (current = dt),
                                  getPlacedStudent(dt.id)
                              "
                            >
                              <i class="dropdown-icon lnr-inbox"></i>
                              <span>View students </span>
                            </button>
                          </div>
                          <div
                            v-if="
                              Number(dt.studentPlaced) > 0 &&
                              has_permission(
                                'placements.admin.list.remove_school_placements'
                              )
                            "
                          >
                            <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              @click="removePlacement(dt)"
                            >
                              <i class="dropdown-icon lnr-inbox"></i>
                              <span>Withdraw placements</span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
              <div class="alert alert-info" v-else>
                <h5>No Record Found</h5>
              </div>
              <!-- for easy print -->
              <vue-easy-print tableShow ref="easyPrint2" style="display: none">
                <table
                  class="align-middle my-3 table table-borderless table-striped table-hover m-2"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="40%">School Details</th>
                      <th width="35%" class="text-center">Quota Info</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(dt, index) in schools_print" :key="index">
                      <td class="text-muted">{{ index + 1 }}</td>
                      <td>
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
                                {{ dt.school_name }}
                                {{ dt.lga && dt.lga.lganame }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.school_category }} ({{
                                  dt.school_category
                                }})
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ dt.school_code }}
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
                            </div>
                          </div>
                        </div>
                      </td>

                      <td class="text-center">
                        <div class="d-flex justify-content-between">
                          <div class="">
                            Quota:
                            <p>
                              <span class="badge badge-success">{{
                                dt.quota
                              }}</span>
                            </p>
                          </div>
                          <div class="">
                            Student Placed:
                            <p>
                              <span class="badge badge-secondary">{{
                                dt.studentPlaced
                              }}</span>
                            </p>
                          </div>
                          <div class="">
                            Quota Left:
                            <p>
                              <span class="badge badge-danger">{{
                                Number(dt.quota) - Number(dt.studentPlaced)
                              }}</span>
                            </p>
                          </div>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </vue-easy-print>
              <!-- for easy print -->
            </div>
          </div>

          <div class="card-footer table-responsive">
            <pagination
              :links="schools.links"
              v-on:fetchDataFrom="getNextPage($event)"
            ></pagination>
          </div>
        </div>
      </div>
    </div>
    <!-- MODALS -->
    <b-modal
      id="showStudents"
      size="xl"
      :title="`List of students placed From ${current.school_name}`"
      hide-footer
    >
      <div class="card">
        <div class="card-body">
          <div class="table-responsive-sm">
            <VueElementLoading
              :active="loading2"
              spinner="line-scale"
              color="var(--primary)"
            />
            <button class="btn btn-primary mb-3" @click="print">
              <i class="fa fa-print"></i> Print
            </button>
            <h6 style="float: right">
              Total Placed
              <span class="badge badge-info">{{ current.studentPlaced }}</span>
            </h6>
            <vue-easy-print tableShow ref="easyPrint">
              <div class="table-responsive">
                <table
                  class="table table-bordered table-sm table-striped table-hover"
                >
                  <thead>
                    <tr>
                      <th>#</th>
                      <th style="width: 25%">Student Information</th>
                      <th style="width: 34%">Primary School</th>
                      <th style="width: 34%">Placed To</th>
                      <th style="width: 34%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(stu, index) in student_placement_secondary"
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
                                :src="stu.user && stu.user.image"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  stu.user &&
                                  stu.user.lname +
                                    " " +
                                    stu.user.fname +
                                    " " +
                                    stu.user.mname
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ stu.user && stu.user.sex }}
                                {{ stu.user && stu.user.religion }}
                              </div>
                            </div>
                            <div
                              class="widget-content-right"
                              v-if="stu.user && stu.user.userid"
                            >
                              <div class="badge badge-danger">
                                {{ stu.user && stu.user.userid }}
                              </div>
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div
                          class="widget-content p-0"
                          v-if="stu.primary_school != null"
                        >
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="stu.primary_school.school_logo"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ stu.primary_school.school_name }}
                              </div>
                              <div class="widget-subheading">
                                {{
                                  stu.primary_school.lga &&
                                  stu.primary_school.lga.lganame + " LGA"
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ stu.primary_school.school_type.type }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ stu.primary_school.school_code }}
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="alert alert-danger" v-else>
                          <p>No placement found</p>
                        </div>
                      </td>
                      <td>
                        <div
                          class="widget-content p-0"
                          v-if="stu.secondary_school != null"
                        >
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="stu.secondary_school.school_logo"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ stu.secondary_school.school_name }}
                              </div>
                              <div class="widget-subheading">
                                {{
                                  stu.secondary_school.lga &&
                                  stu.secondary_school.lga.lganame + " LGA"
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ stu.secondary_school.school_type.type }}
                              </div>
                            </div>
                            <div class="widget-content-right">
                              <div class="badge badge-danger">
                                {{ stu.secondary_school.school_code }}
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="alert alert-danger" v-else>
                          <p>No placement found</p>
                        </div>
                      </td>
                      <td class="">
                        <div class="btn-actions-pane-right actions-icon-btn">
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
                                @click="
                                  $bvModal.show('change_school');
                                  pass_data(stu);
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Change school </span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </vue-easy-print>
          </div>
        </div>
      </div>
    </b-modal>

    <b-modal id="change_school" size="xl" title="Change school" hide-footer>
      <div v-if="current2.user" class="card">
        <VueElementLoading
          :active="loadData"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="card-body">
          <div class="table-responsive-sm">
            <VueElementLoading
              :active="loading2"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="row">
              <div class="col-md-6 mb-2 border-right">
                <h5 class="text-muted">Student info</h5>
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-5">
                        <img
                          style="width: 100%"
                          class="img-fluid"
                          :src="current2.user.image"
                          alt=""
                        />
                      </div>
                      <div class="col-md-7">
                        <div class="row">
                          <div class="col-md-12">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Student Id</span>
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="current2.user.userid"
                                disabled
                              />
                            </div>
                          </div>
                          <div class="col-md-12 mt-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Surname</span>
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="current2.user.lname"
                                disabled
                              />
                            </div>
                          </div>
                          <div class="col-md-12 mt-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">First Name</span>
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="current2.user.fname"
                                disabled
                              />
                            </div>
                          </div>
                          <div class="col-md-12 mt-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Other Name</span>
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="current2.user.mname"
                                disabled
                              />
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row mt-3">
                      <div class="col-md-6 mb-2">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Date of birth</span>
                          </div>
                          <input
                            type="date"
                            class="form-control"
                            v-model="current2.user.dob"
                            disabled
                          />
                        </div>
                      </div>
                      <div class="col-md-6 mb-2">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Gender</span>
                          </div>
                          <select
                            name=""
                            class="form-control"
                            disabled
                            v-model="current2.user.sex"
                          >
                            <option value="">--Select Gender--</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 mb-2 border-right">
                <h5 class="text-muted">Current school info</h5>
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md-3">
                        <img
                          style="width: 100%"
                          class="img-fluid"
                          :src="current2.school_logo"
                          alt=""
                        />
                      </div>
                      <div class="col-md-9">
                        <div class="row">
                          <div class="col-md-12">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Name</span>
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="current2.school_name"
                                disabled
                              />
                            </div>
                          </div>
                          <div class="col-md-12 mt-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Email</span>
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="current2.school_email"
                                disabled
                              />
                            </div>
                          </div>
                          <div class="col-md-12 mt-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Category</span>
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                v-model="current2.school_category"
                                disabled
                              />
                            </div>
                          </div>
                          <div class="col-md-12 mt-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text"
                                  >School type</span
                                >
                              </div>
                              <input
                                type="text"
                                class="form-control"
                                :value="getname(current2.school_type_id)"
                                disabled
                              />
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row mt-3">
                      <div class="col-md-6 mb-2">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Code</span>
                          </div>
                          <input
                            type="text"
                            class="form-control"
                            v-model="current2.school_code"
                            disabled
                          />
                        </div>
                      </div>
                      <div class="col-md-6 mb-2">
                        <div class="input-group">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Phone</span>
                          </div>
                          <input
                            type="text"
                            class="form-control"
                            v-model="current2.school_phone"
                            disabled
                          />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12 mb-2 mt-3">
                <h5 class="text-muted text-center">Change school to:</h5>
                <div class="card">
                  <div class="card-body">
                    <div class="row">
                      <div class="col-md 5 mb-1">
                        <div class="col-md-12 mb-2">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">School LGA</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="filters2.lga"
                            >
                              <option value="">--Choose LGA--</option>
                              <option
                                v-for="lga in lgas"
                                :value="lga.id"
                                :key="lga.id"
                              >
                                {{ lga.lganame }}
                              </option>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-12">
                          <div class="input-group mb-5">
                            <input
                              type="text"
                              class="form-control"
                              v-model="filters2.search"
                              placeholder="School name, code ...."
                              name=""
                              id=""
                            />

                            <div class="input-group-prepend">
                              <button
                                class="btn btn-success"
                                type="button"
                                @click="getSchool(filters2)"
                              >
                                <span v-if="!loadSchool">Search</span>
                                <i
                                  v-if="loadSchool"
                                  class="fa fa-spinner fa-spin"
                                ></i>
                              </button>
                            </div>
                          </div>

                          <p class="mb-0">
                            Select school below after searching
                          </p>
                          <v-select
                            label="school_name"
                            v-model="new_school"
                            :options="all_schools"
                          >
                          </v-select>
                        </div>
                      </div>
                      <div class="col-md-7">
                        <div class="card">
                          <div
                            class="card-body"
                            v-if="Object.keys(new_school).length > 2"
                          >
                            <div class="row">
                              <div class="col-md-3">
                                <img
                                  style="width: 100%"
                                  class="img-fluid"
                                  :src="new_school.school_logo"
                                  alt=""
                                />
                              </div>
                              <div class="col-md-9">
                                <div class="row">
                                  <div class="col-md-12">
                                    <div class="input-group">
                                      <div class="input-group-prepend">
                                        <span class="input-group-text"
                                          >Name</span
                                        >
                                      </div>
                                      <input
                                        type="text"
                                        class="form-control"
                                        v-model="new_school.school_name"
                                        disabled
                                      />
                                    </div>
                                  </div>
                                  <div class="col-md-12 mt-3">
                                    <div class="input-group">
                                      <div class="input-group-prepend">
                                        <span class="input-group-text"
                                          >Email</span
                                        >
                                      </div>
                                      <input
                                        type="text"
                                        class="form-control"
                                        v-model="new_school.school_email"
                                        disabled
                                      />
                                    </div>
                                  </div>
                                  <div class="col-md-12 mt-3">
                                    <div class="input-group">
                                      <div class="input-group-prepend">
                                        <span class="input-group-text"
                                          >Category</span
                                        >
                                      </div>
                                      <input
                                        type="text"
                                        class="form-control"
                                        v-model="new_school.school_category"
                                        disabled
                                      />
                                    </div>
                                  </div>
                                  <div class="col-md-12 mt-3">
                                    <div class="input-group">
                                      <div class="input-group-prepend">
                                        <span class="input-group-text"
                                          >School type</span
                                        >
                                      </div>
                                      <input
                                        type="text"
                                        class="form-control"
                                        :value="
                                          getname(new_school.school_type_id)
                                        "
                                        disabled
                                      />
                                    </div>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="row mt-3">
                              <div class="col-md-6 mb-2">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Code</span>
                                  </div>
                                  <input
                                    type="text"
                                    class="form-control"
                                    v-model="new_school.school_code"
                                    disabled
                                  />
                                </div>
                              </div>
                              <div class="col-md-6 mb-2">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Phone</span>
                                  </div>
                                  <input
                                    type="text"
                                    class="form-control"
                                    v-model="new_school.school_phone"
                                    disabled
                                  />
                                </div>
                              </div>
                            </div>
                            <div class="mt-3">
                              <div class="card">
                                <div class="card-body">
                                  <p>Quota Information</p>
                                  <table
                                    class="table table-lg table-hover table-striped"
                                  >
                                    <tbody>
                                      <tr>
                                        <td>Total Quota</td>
                                        <td>
                                          <span
                                            class="badge badge-success text-white"
                                            >{{
                                              new_school.placement_quotas
                                                .length > 0
                                                ? new_school.placement_quotas[0]
                                                    .quota
                                                : 0
                                            }}</span
                                          >
                                        </td>
                                        <td>Total Placed</td>
                                        <td>
                                          <span
                                            class="badge badge-info text-white"
                                            >{{
                                              new_school.student_placement_secondary_count
                                            }}</span
                                          >
                                        </td>
                                        <th>Available</th>
                                        <td>
                                          <span
                                            class="badge badge-danger text-white"
                                            >{{
                                              (new_school.placement_quotas
                                                .length > 0
                                                ? Number(
                                                    new_school
                                                      .placement_quotas[0].quota
                                                  )
                                                : 0) -
                                              Number(
                                                new_school.student_placement_secondary_count
                                              )
                                            }}</span
                                          >
                                        </td>
                                      </tr>
                                    </tbody>
                                  </table>
                                  <div>
                                    <button
                                      @click="changeStudentSchool(new_school)"
                                      v-if="
                                        new_school.placement_quotas.length >
                                          0 &&
                                        Number(
                                          new_school.placement_quotas[0].quota
                                        ) -
                                          Number(
                                            new_school.student_placement_secondary_count
                                          ) >
                                          0
                                      "
                                      type="button"
                                      class="btn btn-lg btn-block btn-success"
                                    >
                                      CHANGE TO THIS SCHOOL
                                    </button>
                                    <button
                                      v-else
                                      disabled
                                      type="button"
                                      class="btn btn-lg btn-block btn-success"
                                    >
                                      SCHOOL OUT OF QUOTA
                                    </button>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="card-body" v-else>
                            <div class="alert alert-info">
                              <h5>No school selected</h5>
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
    </b-modal>
    <!-- END MODAL -->
  </div>
</template>

<script>
import toastr from "toastr";
import vueEasyPrint from "vue-easy-print";
import VueElementLoading from "vue-element-loading";
import ImageUpload from "@/Layout/Components/ImageUpload";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import vSelect from "vue-select";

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
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
export default {
  props: {
    localGovt: Array,
  },
  components: {
    vueEasyPrint,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    "v-select": vSelect,
    Pagination,
  },
  layout: (h, page) => h(Main, [page]),

  data: function () {
    return {
      schools: { data: [] },
      schools2: { data: [] },
      analytics: {},
      lgas: {},
      filters: { lga: "" },
      school_type: {},
      filters2: {},
      sessions: {},
      schools_print: {},
      school_adm_cat: {},
      student_placement_secondary: {},
      loading: false,
      analyticsLoading: false,
      current: { student_placement_secondary: [] },
      loading2: false,
      current2: {},
      new_school: {
        placement_quotas: [],
        student_placement_secondary_count: 0,
      },
      school_search: "",
      loadSchool: false,
      all_schools: [],
      school_type: [],
      loadData: false,
    };
  },
  methods: {
    print() {
      this.$refs.easyPrint.print();
    },

    fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
        this.lgas = res.data;
      });
    },

    print2() {
      this.loading = true;
      let uri = this.route("placements.admin.list.getOutgoingQuotaPrint");
      axios
        .post(uri, { filters: this.filters })
        .then((res) => {
          this.schools_print = res.data.print;
          if (this.schools_print) {
            this.$refs.easyPrint2.print();
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    removePlacement(d) {
      this.$swal({
        icon: "info",
        title: "Remove all student placements for this school",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");

          axios
            .get(
              this.route("placements.admin.list.remove_all_placements", {
                school_id: d.id,
                session_id: d.session_id,
                type: 1,
              })
            )
            .then((res) => {
              this.refresh();
            })
            .catch((er) => {
              this.$swal("Error", "Something went wrong.", "Error");
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    pass_data(d) {
      this.current2 = d;
    },
    getname(s) {
      switch (s) {
        case 1:
          return "Primary school";
          break;
        case 2:
          return "Junior secondary school";

          break;
        case 3:
          return "Senior secondary school";

          break;
        case 4:
          return "Combined secondary school";

          break;
      }
    },
    getSchool(d) {
      this.loadSchool = true;
      this.new_school = {
        placement_quotas: [],
        student_placement_secondary_count: 0,
      };
      this.all_schools = [];
      axios
        .post(this.route("placements.admin.list.get_all_schools"), {
          filters: d,
          sec_school_id: this.current2.school_placed,
        })
        .then((res) => {
          this.all_schools = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loadSchool = false;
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
    getPlacedStudent(school_id) {
      this.loading2 = true;
      var url = this.route("placements.admin.list.get_placed_student", {
        school_id: school_id,
      });
      axios
        .post(url, { filters: this.filters })
        .then((res) => {
          this.student_placement_secondary = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading2 = false;
        });
    },
    calculatePercentage(total_placed, total_quota) {
      var tot = Math.floor(
        Math.round(
          ((total_placed ? total_placed : 0) /
            (total_quota == 0 ? 1 : total_quota)) *
            100
        )
      );
      return tot;
    },
    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
      this.$emit("filters", this.filters);
    },
    calculateQuotas(primaryQuota, SecondaryQuota) {
      return Number(primaryQuota) + Number(SecondaryQuota);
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
    getSchoolAdmissionCategory() {
      var url = this.route(
        "core.structure.school.get_school_admission_category"
      );
      axios
        .get(url)
        .then((res) => {
          this.school_adm_cat = res.data.data;
        })
        .catch((err) => {});
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("placements.admin.list.getOutgoingQuota");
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
    getSchoolQuotaAnalytics(filters) {
      this.analyticsLoading = true;
      this.loading = true;
      let uri = this.route(
        "placements.admin.list.paginated_placement_list_analytics"
      );
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.analytics = res.data.analytics;
        })
        .catch((err) => {})
        .finally(() => {
          this.analyticsLoading = false;
        });
    },

    getSessions() {
      var url = this.route("core.structure.calendar.session.index");
      axios
        .get(url)
        .then((res) => {
          this.sessions = res.data.data;
        })
        .catch((err) => {});
    },
    changeStudentSchool(changed_school) {
      this.$swal({
        icon: "info",
        title: "Change student school",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          let payload = {
            user_id: this.current2.user.id,
            school_placed: this.current2.school_placed,
            changed_school_id: changed_school.id,
          };
          this.loadData = true;
          axios
            .post(this.route("placements.admin.list.change_school"), payload)
            .then((res) => {
              this.$swal(
                "Success",
                "Student school changed successfully.",
                "success"
              );
              this.getPlacedStudent(this.current.id);
              this.all_schools = [];
              this.new_school = {
                placement_quotas: [],
                student_placement_secondary_count: 0,
              };
              this.$bvModal.hide("change_school");
            })
            .catch((er) => {
              if (
                er.response.status == 405 &&
                er.response.data.message == "Has registration entry"
              ) {
                return this.$swal(
                  "Not allowed",
                  "This student already have an active registration. Please remove student registration entry for this session term  before proceeding.",
                  "error"
                );
              }
              this.$swal("Error", "Something went wrong.", "error");
            })
            .finally(() => {
              this.loadData = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    refresh() {
      this.getPaginatedSchools();
      this.getSchoolType();
      this.getSchoolAdmissionCategory();
      this.getSessions();
      this.getSchoolQuotaAnalytics(this.filters);
    },
  },
  mounted() {
    this.refresh();
    this.fetchMoestLgas();
    this.getSchoolType();
  },
};
</script>
<style scoped>
.mySpin {
  display: none;
}
.hover-style:hover {
  color: black !important;
  background-color: rgba(0, 128, 0, 0.765) !important;
}
.pointer {
  cursor: pointer !important;
}
.underline:hover {
  text-decoration: underline !important;
}
</style>
