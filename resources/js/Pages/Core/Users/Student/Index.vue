<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div>
        <div>
          <div class="row">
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
                      >Total Students: {{ ana.TOTAL_STUDENTS }}</span
                    >
                    <div class="widget-content-wrapper">
                      <div class="widget-content-left pr-2 fsize-1">
                        <div class="widget-numbers mt-0 fsize-1 text-alternate">
                          {{
                            calculatePacentage(
                              ana.TOTAL_STUDENTS,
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
                                ana.TOTAL_STUDENTS,
                                ana.TOTAL_COMPL
                              ) + '%'
                            "
                            aria-valuemin="0"
                            aria-valuemax="100"
                            :style="
                              'width:' +
                              calculatePacentage(
                                ana.TOTAL_STUDENTS,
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
                          >{{ ana.TOTAL_COMPL ? ana.TOTAL_COMPL : 0 }} Completed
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
        <div class="row">
          <div class="col-sm-12">
            <div class="mb-3 card">
              <div class="card-header-tab card-header">
                <div
                  class="card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                  Student Manager
                </div>
                <div
                  class="btn-actions-pane-right text-capitalize actions-icon-btn d-flex"
                >
                  <span
                    class="badge badge-dark mr-3"
                    style="font-size: 14px"
                    v-if="totalLin"
                  >
                    Students with LIN
                    <span
                      class="badge badge-light ml-2 text-danger"
                      style="font-size: 16px; font-weight: 900"
                    >
                      {{ totalLin.toLocaleString() }}
                    </span>
                  </span>
                  <!-- v-if="
                      $page.props.auth.user.user_type.id == 1 ||
                      ($page.props.auth.school.school_category == 'public' &&
                        $page.props.auth.school.school_type.id == 1)
                    " -->
                  <div>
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
                          v-if="$page.props.auth.user.user_type_id == 3"
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('add-student')"
                        >
                          <i
                            class="pe-7s-note icon-gradient bg-grow-early mr-2"
                          ></i>
                          <span>Add Learner's with LIN</span>
                        </button>
                        <!-- v-if="has_permission('core.users.students.create')" -->
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('upload-student')"
                          v-if="
                            $page.props.auth.user.user_type_id == 1 &&
                            $page.props.auth.user.ministry_staff.staff_type !=
                              'zonal' &&
                            $page.props.auth.user.user_type_id == 1 &&
                            has_permission('core.users.students.create.multiple')
                          "
                        >
                          <!-- && has_permission('core.users.students.create') -->
                          <i
                            class="pe-7s-note icon-gradient bg-grow-early mr-2"
                          ></i>
                          <span>Upload Multiple Students</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="generateStudentNumber"
                          v-if="
                            $page.props.auth.user.user_type_id == 1 &&
                            has_permission('core.user.student.generate_id')
                          "
                        >
                          <!-- v-if="has_permission('core.user.student.generate_id')" -->
                          <i
                            class="pe-7s-note icon-gradient bg-grow-early mr-2"
                          ></i>
                          <span>Generate Learners ID </span>
                        </button>
                        <!-- <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('delete-student')"
                          v-if="has_permission('core.user.student.purge')"
                        >
                          <i class="pe-7s-trash icon-gradient bg-grow-early mr-2"></i>
                          <span>Delete All Students Records </span>
                        </button> -->
                      </div>
                    </b-dropdown>
                  </div>
                </div>
              </div>
              <div class="card-body">
                <div class="row mb-3">
                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Filter by gender</span>
                      </div>
                      <select
                        class="form-control custom-select"
                        v-model="filters.sex"
                        @change="
                          getAnalytics(filters);
                          getPaginatedStudents(filters);
                        "
                      >
                        <option value="">--select--</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-3 mb-2">
                    <div class="input-group">
                      <div class="input-group-prepend">
                        <span class="input-group-text">Search</span>
                      </div>
                      <input
                        type="text"
                        name=""
                        id=""
                        class="form-control"
                        v-model="filters.search"
                        @input="
                          getAnalytics(filters);
                          getPaginatedStudents(filters);
                        "
                      />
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
                          getPaginatedStudents(filters);
                        "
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
                        v-model="filters.categories"
                        @change="
                          getAnalytics(filters);
                          getSchool(filters);
                          getPaginatedStudents(filters);
                        "
                      >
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
                          set_showable();
                          getAnalytics(filters);
                          getPaginatedStudents(filters);
                          getSchool(filters);
                        "
                      >
                        <option value="">--Choose--</option>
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
                    v-if="
                      $page.props.auth.user.user_type_id == 1 &&
                      (filters.categories != null ||
                        filters.lga != null ||
                        filters.school_type != null)
                    "
                  >
                    <v-select
                      label="school_name"
                      v-model="filters.school_id"
                      :options="schools"
                      @input="showSchoolInfo()"
                    ></v-select>
                  </div>
                  <!-- <div class="col-md-3" v-if="filters.lga && filters.categories && filters.school_id">
                      <button v-if="this.$page.props.auth.user.user_type_id == 1" @click="downloadExcel" class="btn btn-primary">Download Student Details</button>
                    </div> -->
                </div>
                <div class="" :key="componentKey">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div class="table-responsive-sm" v-if="students.data.length">
                    <table class="table table-sm table-striped table-hover">
                      <thead>
                        <tr>
                          <th width="5%">#</th>
                          <th width="45%">Basic Info</th>
                          <th width="45%">School</th>
                          <th width="5%">Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr
                          v-for="(stu, index) in students.data"
                          :key="`student${index}`"
                        >
                          <td>{{ index + 1 }}</td>
                          <td>
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    :src="
                                      stu.image + '?timestamp=' + Date.now()
                                    "
                                    width="42"
                                    height="50"
                                    :alt="`student-img-${index}`"
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{
                                      stu.lname +
                                      " " +
                                      stu.fname +
                                      " " +
                                      stu.mname
                                    }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ stu.sex }} {{ stu.religion }}
                                  </div>
                                  <span
                                    class="badge"
                                    :class="
                                      stu.profile_completed == 'yes'
                                        ? 'badge-success'
                                        : 'badge-secondary'
                                    "
                                  >
                                    {{
                                      stu.profile_completed == "yes"
                                        ? "Profile completed"
                                        : "Profile not completed"
                                    }}
                                  </span>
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
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    width="42"
                                    height="50"
                                    :src="
                                      stu.school_logo +
                                      '?timestamp=' +
                                      Date.now()
                                    "
                                    alt=""
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{ stu.school_name }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ stu.lganame + " LGA" }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ stu.type }}
                                  </div>
                                </div>
                                <div class="widget-content-right">
                                  <div class="badge badge-danger">
                                    {{ stu.school_code }}
                                  </div>
                                </div>
                              </div>
                            </div>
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
                                  <inertia-link
                                    :href="profileLink(stu.user_id)"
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
                                      $bvModal.show('edit-student');
                                      getCurrent(stu);
                                    "
                                    v-if="
                                      has_permission('core.users.students.edit')
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Edit Student</span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="doLoginAs(stu.user_id, stu.fname)"
                                    v-if="
                                      has_permission(
                                        'core.users.students.login_as'
                                      )
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Login in as</span>
                                  </button>
                                </div>
                                <div>
                                  <!-- v-if="
                                      has_permission(
                                        'core.users.students.update_bece_school'
                                      )
                                    " -->
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="updateBeceSchool(stu.user_id)"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Update Bece School</span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      $bvModal.show('change-pic');
                                      getCurrent(stu);
                                    "
                                    v-if="
                                      has_permission(
                                        'core.users.students.change_picture'
                                      )
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Upload Passport</span>
                                  </button>
                                </div>
                                <div
                                  v-if="$page.props.auth.user.user_type_id == 1"
                                >
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="purgeStudent(stu.user_id)"
                                    v-if="
                                      has_permission(
                                        'core.users.students.delete'
                                      )
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Delete Student</span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="resetPassword(stu)"
                                    v-if="
                                      has_permission(
                                        'core.users.students.reset_password'
                                      )
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Reset Password</span>
                                  </button>
                                </div>
                                <div></div>
                                <div
                                  v-if="
                                    has_permission(
                                      'core.users.admin.change_school'
                                    )
                                  "
                                >
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      pass_data(stu);
                                      $bvModal.show('change-school');
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Change School</span>
                                  </button>
                                </div>
                                <div></div>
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
                  :links="students.links"
                  v-on:fetchDataFrom="getNextPage($event)"
                ></pagination>
              </div>
            </div>
          </div>
        </div>
      </div>
    </transition>
    <b-modal id="create-student" size="lg" hide-footer title="Create Student">
      <CreateStudent
        :my_modal="this.$bvModal"
        :lgas="lgas"
        :school_type="school_type"
        @student_created="
          getPaginatedStudents(filters);
          getAnalytics(filters);
        "
      />
    </b-modal>
    <!-- create Application modal -->
    <b-modal
      id="add-student"
      size="lg"
      hide-footer
      title="Add Learner's To Class"
    >
      <AddStudentToClass
        :my_modal="this.$bvModal"
        @student_added="
          getPaginatedStudents(filters, currentpg);
          getAnalytics(filters);
        "
      />
    </b-modal>
    <!-- END create Application modal -->
    <!-- create Application modal -->
    <b-modal id="edit-student" size="lg" hide-footer title="Edit Student">
      <EditStudent v-if="1 == 0"
        :my_modal="this.$bvModal"
        :data="edit_student"
        @updated="
          getPaginatedStudents(filters, currentpg);
          getAnalytics(filters);
        "
      />
      <div class="alert alert-warning text-center" v-else>
        <h4>Service currently unavailable</h4>
      </div>
    </b-modal>
    <!-- END create Application modal -->
    <b-modal
      id="upload-student"
      size="lg"
      hide-footer
      title="Add Multiple Students"
    >
      <UploadStudent
      v-if="1 == 0"
        :my_modal="this.$bvModal"
        :lgas="lgas"
        :school_type="school_type"
        @student-uploaded="
          getPaginatedStudents(filters);
          getAnalytics(filters);
        "
      />
      <div class="alert alert-warning text-center" v-else>
        <h4>Service currently unavailable</h4>
      </div>
    </b-modal>
    <!-- END create Application modal -->
    <b-modal
      id="delete-student"
      size="md"
      hide-footer
      title="Delete All Students' Records"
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
            @submit.prevent="purgeAllStudent"
            enctype="multipart/form-data"
          >
            <h5 class="text-center mb-2">
              This action will
              <strong>DELETE ALL STUDENTS' RECORDS</strong> including
            </h5>
            <ul>
              <li>Scores in result</li>
              <li>Attendance / Class Register</li>
              <li>Subject Registration</li>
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
    <b-modal
      id="change-school"
      size="md"
      hide-footer
      title="Change Student School."
    >
      <Change
        :my_modal="this.$bvModal"
        :data="current2"
        @schoolChanged="schoolChanged"
      />
    </b-modal>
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
          id: edit_student.user_id,
          img: edit_student.image,
          type: 'Student',
        }"
        @update-image="logResult"
      />
    </b-modal>
    <!-- End Profile picture modal@update-image="getPaginatedStudents(filters)" -->
  </div>
</template>
<script>
import toastr from "toastr";
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import CreateStudent from "./Partials/CreateStudent";
import AddStudentToClass from "./Partials/AddStudentToClass.vue";
import EditStudent from "./Partials/EditStudent";
import UploadStudent from "./Partials/UploadMultiple";
import VueElementLoading from "vue-element-loading";
import ChangeImage from "../../../Auth/Profile/ChangeImage";
import vSelect from "vue-select";
import Change from "./Partials/Change";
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
    CreateStudent,
    EditStudent,
    VueElementLoading,
    UploadStudent,
    "v-select": vSelect,
    ChangeImage,
    Change,
    AddStudentToClass,
  },
  data() {
    return {
      heading: "Students Manager",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      students: { data: [] },
      user_types: {},
      current: {},
      filters: {},
      edit_student: {},
      report_analytics: {},
      loading: false,
      sts: false,
      sch_n: "",
      lgas: "",
      password: "",
      counts: {},
      current2: {},
      school_type: [],
      schools: [],
      student_analytics: [],
      user_type: "",
      school_category: "",
      school_typ: "",
      schoolId: this.$page.props.auth.school.id,
      return_to_backend: {},
      totalLin: "",
      componentKey: 0,
      currentpg: 1,
    };
  },

  methods: {
    logResult() {
      this.getPaginatedStudents(this.filters, this.currentpg);
    },
    updateBeceSchool(user_id, admission_id) {
      this.$swal({
        icon: "warning",
        title: "Update Student Bece School",
        text: "Are you sure you want to Perform this action ?",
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
            url: this.route("core.users.students.change_bece_school"),
            data: {
              user_id: user_id,
              school_id: this.$page.props.auth.school.id,
            },
          })
            .then((res) => {
              if (res.data.status) {
                toastr.success("Operation Successful", "success");
                this.loading = false;
                this.getRegisteredStudents(this.filters);
              } else {
                this.$swal("Error", res.data.message, "error");
              }
            })
            .catch((err) => {
              this.loading = false;
              // toastr.error('Error Removing Students Record', "error");
            })
            .finally(() => {
              this.loading = false;
              this.getRegisteredStudents(this.filters);
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    pass_data(d) {
      this.current2 = d;
    },
    schoolChanged() {
      this.fetchParentApplicants(this.admissions.id);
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
    removeFromSchool(user_id) {
      this.$swal({
        icon: "warning",
        title: "Change Student School",
        text: "Are you sure you want to Perform this action ?",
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
            url: this.route("core.users.students.change_school"),
            data: { user_id: user_id },
          })
            .then((res) => {
              if (res.data.status) {
                toastr.success("Operation Successful", "success");
                this.loading = false;
                this.getRegisteredStudents(this.filters);
              } else {
                this.$swal("Error", res.data.message, "error");
              }
            })
            .catch((err) => {
              this.loading = false;
              // toastr.error('Error Removing Students Record', "error");
            })
            .finally(() => {
              this.loading = false;
              this.getRegisteredStudents(this.filters);
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    // method to get all teachers
    getPaginatedStudents(fil = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.users.students.paginated");
      axios
        .post(uri, { filters: fil })
        .then((res) => {
          this.students = res.data.data;
          this.counts.total = res.data.total;
          this.counts.female_count = res.data.female_count;
          this.counts.male_count = res.data.male_count;
          this.return_to_backend = res.data.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.componentKey += 1;
        });
    },
    getNextPage(k) {
      this.getPaginatedStudents(this.filters, k);
      this.currentpg = k;
    },
    closeMe() {
      this.$bvModal.hide("delete-student");
    },
    getCurrent(data) {
      this.edit_student = data;
    },
    purgeStudent(user_id) {
      this.$swal({
        icon: "warning",
        title: "Remove Student Record",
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
            url: this.route("core.users.students.purge"),
            data: { user_id: user_id },
          })
            .then((res) => {
              if (res.data.status) {
                toastr.success("Operation Successful", "success");
                this.loading = false;
                this.getPaginatedStudents(this.filters, this.currentpg);
              } else {
                this.$swal("Error", res.data.message, "error");
              }
            })
            .catch((err) => {
              this.loading = false;
              // toastr.error('Error Removing Students Record', "error");
            })
            .finally(() => {
              this.loading = false;
              this.getPaginatedStudents(this.filters, this.currentpg);
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    purgeAllStudent() {
      if (this.password != "") {
        this.$swal({
          icon: "warning",
          title: "Remove All Student Record",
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
              url: this.route("core.users.students.purge_all", {
                school_id: this.$page.props.auth.school.id,
              }),
              data: { password: this.password },
            })
              .then((res) => {
                toastr.success("Operation Successful", "success");
                this.getPaginatedStudents(this.filters, this.currentpg);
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
    calculatePacentage(total, param) {
      try {
        var tot = Math.floor(Math.round((100 * param) / total));
        return tot;
      } catch (error) {
        // console.log(error);
      }
    },
    generateStudentNumber() {
      //   console.log(this.filters.school_id.id);
      this.$swal({
        icon: "warning",
        title: "This action will generate All Student Number",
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
            method: "get",
            url: this.route("core.users.students.generate_number", {
              school_id:
                this.filters.school_id &&
                this.filters.school_id.id &&
                this.filters.school_id.id > 0
                  ? this.filters.school_id.id
                  : this.$page.props.auth.school.id,
            }),
          })
            .then((res) => {
              toastr.success("Operation Successful", "success");
              this.getPaginatedStudents(this.filters, this.currentpg);
              this.closeMe();
            })
            .catch((err) => {
              this.loading = false;
              toastr.error("Error generating student ID", "error");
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
    doLoginAs(id, name) {
      this.$swal({
        icon: "info",
        title: "Login As " + name,
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          this.$inertia.visit(route("dologin"), {
            method: "post",
            data: { id: id },
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },
    fetchMoestLgas() {
      axios.get(this.route("api.get_moest_lga")).then((res) => {
        this.lgas = res.data;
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
    getAnalytics(filt = null) {
      axios
        .post(this.route("core.users.students.analytics"), { filters: filt })
        .then((res) => {
          this.student_analytics = res.data.data;
          this.report_analytics = res.data.profile;
          this.totalLin = res.data.total_lin;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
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
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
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
    showSchoolInfo() {
      this.getAnalytics(this.filters);
      this.getPaginatedStudents(this.filters, this.currentpg);
    },
  },
  created() {
    eventBus.$on("updateImg", () => {
      this.getPaginatedStudents(this.filters, this.currentpg);
      // location.reload();
    });
  },
  computed: {},
  mounted() {
    this.getUserType();
    this.getPaginatedStudents();
    this.fetchMoestLgas();
    this.getSchoolType();
    this.getAnalytics();
    this.user_type = this.$page.props.auth.user.user_type.id;
    this.school_category = this.$page.props.auth.school.school_category;
    this.school_typ = this.$page.props.auth.school.school_type.id;
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
<style></style>