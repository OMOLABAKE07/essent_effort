<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div>
      <div class="row">
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title text-center">
                  <span class="text-primary">Pry.</span>
                  <span class="widget-numbers text-dark">{{
                    teacher_analytics.total_primary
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
                      >{{ teacher_analytics.total_primary_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ teacher_analytics.total_primary_female }}</span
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
                  <span class="text-primary">Jnr.</span>
                  <span class="widget-numbers text-dark">{{
                    teacher_analytics.total_junior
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
                      >{{ teacher_analytics.total_junior_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ teacher_analytics.total_junior_female }}</span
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
                  <span class="text-primary">Snr.</span>
                  <span class="widget-numbers text-dark">{{
                    teacher_analytics.total_senior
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
                      >{{ teacher_analytics.total_senior_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ teacher_analytics.total_senior_female }}</span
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
                  <span class="text-primary">Cmb.</span>
                  <span class="widget-numbers text-dark">{{
                    teacher_analytics.total_combine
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
                      >{{ teacher_analytics.total_combine_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ teacher_analytics.total_combine_female }}</span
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
                    teacher_analytics.total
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
                      >{{ teacher_analytics.total_male }}</span
                    ></span
                  ><br />
                  <span
                    >Female
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                      >{{ teacher_analytics.total_female }}</span
                    ></span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="row" v-if="$page.props.auth.user.user_type.id == 1">
        <div class="col" v-for="(ana, ind) in report_analytics" :key="ind">
          <div class="card-shadow-danger mb-3 widget-chart text-left card">
            <div class="widget-content p-0 w-100">
              <div class="widget-content-outer">
                <div class="widget-content-left">
                  <div class="text-dark text-center fsize-1">
                    <b>{{ ana.type }}</b>
                  </div>
                </div>
                <span class="text-dark mb-3"
                  >Total Teachers: {{ ana.TOTAL_TEACHERS }}</span
                >
                <div class="widget-content-wrapper">
                  <div class="widget-content-left pr-2 fsize-1">
                    <div class="widget-numbers mt-0 fsize-1 text-alternate">
                      {{
                        calculatePacentage(
                          ana.TOTAL_TEACHERS,
                          ana.TOTAL_COMPL
                        ) + "%"
                      }}
                    </div>
                  </div>
                  <div class="widget-content-right w-100">
                    <div class="progress-bar-xs progress">
                      <div
                        class="progress-bar bg-alternate"
                        role="progressbar"
                        :aria-valuenow="
                          calculatePacentage(
                            ana.TOTAL_TEACHERS,
                            ana.TOTAL_COMPL
                          ) + '%'
                        "
                        aria-valuemin="0"
                        aria-valuemax="100"
                        :style="
                          'width:' +
                          calculatePacentage(
                            ana.TOTAL_TEACHERS,
                            ana.TOTAL_COMPL
                          ) +
                          '%'
                        "
                      ></div>
                    </div>
                  </div>
                </div>
                <div class="widget-content-left fsize-1">
                  <div class="text-dark text-center">
                    <b
                      >{{ ana.TOTAL_COMPL ? ana.TOTAL_COMPL : 0 }} Verified
                      Profile
                    </b>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Teachers Manager
              </div>
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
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
                      @click="$bvModal.show('create-teacher')"
                      v-if="
                        has_permission('core.user.teachers.create') &&
                        $page.props.auth.user.user_type.id == 1
                      "
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add New Teacher</span>
                    </button>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('upload-teacher')"
                      v-if="has_permission('core.user.teachers.create')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Upload Multiple Teachers</span>
                    </button>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('delete-allocation')"
                      v-if="has_permission('core.user.teacher.delete')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Delete All Teacher Records</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Staff Type Filter</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.user_type"
                      @change="
                        getAnalytics(filters);
                        getPaginatedTeachers(filters);
                      "
                    >
                      <option value="">--select--</option>
                      <option value="non_teaching">Non teaching</option>
                      <option value="teaching">Teaching</option>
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
                        getAnalytics(filters);
                        getSchool(filters);
                        getPaginatedTeachers(filters);
                      "
                    >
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
                      @change="
                        getSchool(filters);
                        getPaginatedTeachers(filters);
                      "
                    >
                      <option value="">--Choose--</option>
                      <option value="public">Public</option>
                      <option
                        value="aprivate"
                        v-if="
                          $page.props.auth.user.ministry_staff
                            .ministry_staff_category != 'tescom' &&
                          $page.props.auth.user.ministry_staff
                            .ministry_staff_category != 'subeb'
                        "
                      >
                        A.Private
                      </option>
                      <option
                        value="uprivate"
                        v-if="
                          $page.props.auth.user.ministry_staff
                            .ministry_staff_category != 'tescom' &&
                          $page.props.auth.user.ministry_staff
                            .ministry_staff_category != 'subeb'
                        "
                      >
                        U.Private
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
                      <span class="input-group-text">School type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_type"
                      @change="
                        getAnalytics(filters);
                        set_showable();
                        getSchool(filters);
                        getPaginatedTeachers(filters);
                      "
                    >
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
                  <v-select
                    label="school_name"
                    v-model="filters.school_id"
                    :options="schools"
                    @input="getPaginatedTeachers(filters)"
                  ></v-select>
                </div>

                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search by name</span>
                    </div>
                    <input
                      type="text"
                      name=""
                      id=""
                      class="form-control"
                      v-model="filters.search"
                      @input="getPaginatedTeachers(filters)"
                    />
                  </div>
                </div>
                <div class="col-md-2 mb-2">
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
              </div>

              <div class="">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div class="table-responsive-sm" v-if="teachers.data.length">
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="5%">#</th>
                        <th width="40%">Basic Info</th>
                        <th width="40%">School</th>
                        <th width="10%">Staff Status</th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(tch, index) in teachers.data" :key="index">
                        <td>{{ index + 1 }}</td>
                        <td>
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="tch.image"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{
                                    tch.lname +
                                    " " +
                                    tch.fname +
                                    " " +
                                    tch.mname
                                  }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.email }}
                                </div>
                                <div class="">
                                  {{ tch.phone }}
                                  <!-- <span
                                    class="badge"
                                    :class="
                                      tch.profile_completed == 'yes'
                                        ? 'badge-success'
                                        : 'badge-secondary'
                                    "
                                  >
                                    {{
                                      tch.profile_completed == "yes"
                                        ? "Profile completed"
                                        : "Profile not completed"
                                    }}
                                  </span> -->
                                  <span
                                    class="badge"
                                    :class="
                                      tch.is_verified == 'yes'
                                        ? 'badge-success'
                                        : 'badge-secondary'
                                    "
                                  >
                                    {{
                                      tch.is_verified == "yes"
                                        ? "Profile Verified"
                                        : "Pending Verification"
                                    }}
                                  </span>
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ tch.userid }}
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
                                  :src="tch.school_logo"
                                  alt=""
                                  class="rounded"
                                />
                              </div>
                              <div class="widget-content-left">
                                <div class="widget-heading">
                                  {{ tch.school_name }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.lganame + " LGA" }}
                                </div>
                                <div class="widget-subheading">
                                  {{ tch.school_type }}
                                </div>
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ tch.school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td>
                          <div class="badge badge-pill badge-alternate">
                            {{ tch.staff_status }}
                          </div>
                        </td>
                        <td>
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
                                <inertia-link
                                  :href="profileLink(tch.user_id)"
                                  tabindex="0"
                                  class="dropdown-item"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i> View
                                  profile
                                </inertia-link>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('edit-teacher');
                                    getCurrent(tch);
                                  "
                                >
                                  <!-- v-if="
                                      has_permission('core.users.teachers.edit')
                                                                          " -->
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Edit teacher</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('change-pic');
                                    getCurrent(tch);
                                  "
                                  v-if="
                                    has_permission('core.users.teachers.edit')
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Upload Passport</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="purgeTeacher(tch.user_id)"
                                  v-if="
                                    has_permission('core.users.teachers.delete')
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Delete Teacher</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="doLoginAs(tch)"
                                  v-if="
                                    has_permission(
                                      'core.users.teachers.login_as'
                                    )
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Login in as</span>
                                </button>
                              </div>
                              <!-- <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('change-school');
                                    getCurrent(tch);
                                  "
                                  v-if="has_permission('core.users.teachers.change_school')"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Change School</span>
                                </button>
                              </div> -->
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="resetPassword(tch)"
                                  v-if="
                                    has_permission(
                                      'core.users.teachers.reset_password'
                                    )
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Reset Password</span>
                                </button>
                              </div>
                              <template
                                v-if="
                                  has_permission('digital_content.add_teacher')
                                "
                              >
                                <div v-if="!tch.digital_content">
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="selectTeacher(tch)"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Select for Digital content</span>
                                  </button>
                                </div>

                                <div
                                  v-if="
                                    tch.is_verified == 'yes' &&
                                    $page.props.auth.user.user_type_id == 1 &&
                                    $page.props.auth.user.ministry_staff
                                      .staff_type == 'zonal' &&
                                    $page.props.auth.user.user_type_id == 1
                                  "
                                >
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="reverseTeacherProfile(tch)"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Reverse Profile Verification</span>
                                  </button>
                                </div>
                                <div v-if="tch.digital_content">
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="removeTeacher(tch)"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Remove for Digital content</span>
                                  </button>
                                </div>
                              </template>
                            </b-dropdown>
                          </div>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="alert alert-info shadow-sm" v-else>
                  <h4>No records found</h4>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <pagination
                :links="teachers.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <!-- create Application modal -->
    <b-modal id="create-teacher" size="xl" hide-footer title="Create Teacher">
      <CreateTeacher
        :my_modal="this.$bvModal"
        :school_type="school_type"
        @teacher_created="
          getPaginatedTeachers(filters);
          getAnalytics(filters);
        "
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal id="edit-teacher" size="xl" hide-footer title="Edit Teacher">
      <EditTeacher
        :my_modal="this.$bvModal"
        :data="edit_teacher"
        @updated="
          getPaginatedTeachers(filters);
          getAnalytics(filters);
        "
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- END create Application modal -->
    <b-modal
      id="upload-teacher"
      size="lg"
      hide-footer
      title="Add Multiple Teacher"
    >
      <UploadTeacher
        :my_modal="this.$bvModal"
        :school_type="school_type"
        @multiple-teacher-created="
          getPaginatedTeachers(filters);
          getAnalytics(filters);
        "
      />
    </b-modal>
    <!-- Filter by school -->
    <!-- END create Application modal -->
    <b-modal
      id="change-school"
      size="md"
      hide-footer
      title="Change Teacher's School"
    >
      <ChangeSchool
        :my_modal="this.$bvModal"
        :data="edit_teacher"
        :school_type="school_type"
        @school-changed="
          getPaginatedTeachers(filters);
          getAnalytics(filters);
        "
      />
    </b-modal>
    <!-- Filter by school -->
    <!-- Edit Profile  picture modal  -->
    <b-modal
      id="change-pic"
      size="md"
      hide-footer
      title="Change profile picture"
    >
      <ChangeImage
        :my_modal="this.$bvModal"
        :user="{
          id: edit_teacher.user_id,
          img: edit_teacher.image,
          type: 'Teachers',
        }"
        @update-image="getPaginatedTeachers(filters)"
      />
    </b-modal>

    <b-modal
      id="delete-allocation"
      size="md"
      hide-footer
      title="Delete All Teachers' Records"
    >
      <div class="main-card card">
        <VueElementLoading
          :active="loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="card-body alert alert-warning">
          <form
            action=""
            @submit.prevent="purgeAllocation"
            enctype="multipart/form-data"
          >
            <h5 class="text-center mb-2">
              This action will
              <strong>DELETE ALL TEACHERS RECORDS</strong> including
            </h5>
            <ul>
              <li>Subject Teacher Allocation</li>
              <li>Class Teacher Allocation</li>
              <li>Teacher's Record</li>
            </ul>
            <h6>
              This action is IRREVERSIBLE. Do you still want to
              <strong>DELETE</strong>? if yes,
            </h6>
            <div class="my-3">
              <div class="row">
                <div class="col-12">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Enter Password</span>
                    </div>
                    <input
                      type="password"
                      name=""
                      v-model="password"
                      required
                      id=""
                      class="form-control"
                    />
                  </div>
                </div>
              </div>
            </div>
            <div class="container py-0 pt-2 text-right">
              <button type="button" class="btn text-warning" @click="closeMe">
                Cancel
              </button>
              <button class="btn text-white btn-warning" type="submit">
                Delete All
              </button>
            </div>
          </form>
        </div>
      </div>
    </b-modal>
    <!-- End Profile picture modal -->
  </div>
</template>

<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import CreateTeacher from "./Partials/CreateTeacher";
import EditTeacher from "./Partials/EditTeacher";
import ChangeSchool from "./Partials/ChangeSchool";
import VueElementLoading from "vue-element-loading";
import UploadTeacher from "./Partials/UploadMultiple";
import ChangeImage from "../../../Auth/Profile/ChangeImage";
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
    CreateTeacher,
    EditTeacher,
    ChangeSchool,
    VueElementLoading,
    UploadTeacher,
    ChangeImage,
  },
  data() {
    return {
      heading: "Teacher's Manager",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      teachers: { data: [] },
      user_types: {},
      school_type: {},
      report_analytics: {},
      schools: [],
      current: {},
      filters: {},
      edit_teacher: {},
      loading: false,
      sch_n: "",
      password: "",
      sts: false,
      lgas: "",
      counts: {},
      teacher_analytics: {},
    };
  },
  methods: {
    reverseTeacherProfile(data) {
      this.$swal({
        icon: "warning",
        title: "Reverse Teacher's Profile   Verification",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          let form_data = new FormData();
          form_data.append("id", data.user_id);
          form_data.append("status", "no");
          axios
            .post(this.route("core.users.teachers.verify_profile"), form_data)
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.getPaginatedTeachers(this.filters);
              this.getAnalytics();
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Incorrect Password Supplied", "error");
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
    selectTeacher(tch) {
      this.loading = true;
      axios
        .post("/digital_content/add_teachers", tch)
        .then((res) => {
          toastr.success("Operation Successful", "success");
          this.getPaginatedTeachers();
        })
        .catch((err) => {
          toastr.error("An error occured", "error");
        })
        .finally(() => (this.loading = false));
    },
    removeTeacher(tch) {
      this.loading = true;
      axios
        .post("/digital_content/remove_teachers/" + tch.user_id)
        .then((res) => {
          toastr.success("Operation Successful", "success");
          this.getPaginatedTeachers();
        })
        .catch((err) => {
          toastr.error("An error occured", "error");
        })
        .finally(() => (this.loading = false));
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
    purgeAllocation() {
      if (this.password != "") {
        this.$swal({
          icon: "warning",
          title: "Remove All Teacher's Allocation",
          text: "Are you sure you want to Perform this operation ?",
          type: "warning",
          showCancelButton: true,
          confirmButtonText: "Yes Continue!",
          cancelButtonText: "No, Exit!",
          cancelButtonColor: "#d92550",
          showCloseButton: true,
          showLoaderOnConfirm: true,
        }).then((result) => {
          if (result.value) {
            this.loading = true;
            axios({
              method: "post",
              url: this.route("core.users.teachers.purge_all", {
                school_id: this.$page.props.auth.school.id,
              }),
              data: { password: this.password },
            })
              .then((res) => {
                toastr.success("Operation Successful", "success");
                this.getPaginatedTeachers(this.filters);
                this.closeMe();
              })
              .catch((err) => {
                this.loading = false;
                toastr.error("Incorrect Password Supplied", "error");
              })
              .finally(() => {
                this.loading = false;
              });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
        });
      }
    },
    closeMe() {
      this.$bvModal.hide("delete-allocation");
    },
    getPaginatedTeachers(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.users.teachers.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.teachers = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getCurrent(data) {
      this.edit_teacher = data;
    },
    getUserType() {
      this.loading = true;
      axios
        .get(route("core.users.get_user_type"))
        .then((res) => {
          this.user_types = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    showSch(data) {
      this.sch_n = data.name;
      this.filters.school_id = data.id;
      this.sts = true;
      this.getPaginatedTeachers(this.filters);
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
      this.getPaginatedTeachers(this.filters);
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
            data: { id: rec.user_id },
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    resetPassword(rec) {
      this.$swal({
        icon: "info",
        title: "Reset " + rec.lname + "'s Password",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          // this.$swal("Info", "Cannot delete question.", "info");
          axios({
            url: route("reset_password"),
            method: "post",
            data: { id: rec.user_id },
          })
            .then((res) => {
              toastr.success("Password Updated Succesfully", "success");
            })
            .catch((err) => {});
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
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
    getAnalytics(filters = null) {
      this.analytics_loading = true;
      axios
        .post(this.route("core.users.teachers.analytics"), { filters: filters })
        .then((res) => {
          this.teacher_analytics = res.data.data;
          this.report_analytics = res.data.profile;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },
    calculatePacentage(total, param) {
      try {
        var tot = Math.floor(Math.round((100 * param) / total));
        return tot;
      } catch (error) {
        // console.log(error);
      }
    },
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },
    getNextPage(k) {
      this.getPaginatedTeachers(this.filters, k);
    },
    purgeTeacher(user_id) {
      this.$swal({
        icon: "warning",
        title: "Remove Teacher Record",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios({
            method: "post",
            url: this.route("core.users.teachers.purge"),
            data: { user_id: user_id },
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.loading = false;
              this.getPaginatedTeachers(this.filters);
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error Deleting Teacher", "error");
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
    set_showable() {
      switch (this.filters.school_type) {
        case 1:
          this.show_primary = true;
          this.show_junior = false;
          this.show_senior = false;
          // console.log('filters is here',this.filters.school_type_id)
          this.col_span = 12;
          break;
        case 2:
          this.show_primary = false;
          this.show_junior = true;
          this.show_senior = false;
          this.col_span = 6;
          break;
        case 3:
          this.show_primary = false;
          this.show_junior = false;
          this.show_senior = true;
          this.col_span = 6;
          break;
        case 4:
          this.show_primary = false;
          this.show_junior = true;
          this.show_senior = true;
          this.col_span = 9;
          break;

        default:
          this.show_primary = true;
          this.show_junior = true;
          this.show_senior = true;
          this.col_span = 18;
          break;
      }
    },

    excelExport(filters) {
      this.loading = true;
      axios
        .get(
          this.route("core.users.teachers.export_to_excel", {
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
          link.setAttribute("download", "Teachers_List" + ".xlsx");
          document.body.appendChild(link);
          link.click();
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  computed: {},
  mounted() {
    this.getSchoolType();
    this.getUserType();
    this.getPaginatedTeachers();
    this.fetchMoestLgas();
    this.getAnalytics();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style></style>
