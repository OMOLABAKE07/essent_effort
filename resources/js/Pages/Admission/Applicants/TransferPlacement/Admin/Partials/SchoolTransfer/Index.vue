<template>
  <div>
    <div class="row">
      <VueElementLoading
        :active="load_analytics"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="col">
        <div class="card mb-3 px-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Total</span> <br />
                <span
                  class="ml-3 text-right text- danger"
                  style="font-weight: 500; font-size: 12px"
                >
                  {{ analytics.total.toLocaleString() }}
                </span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span>
                  M. -
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                  >
                    {{ analytics.total_male.toLocaleString() }}
                  </span>
                </span>
                <br />
                <span>
                  F. -
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                  >
                    {{ analytics.total_female.toLocaleString() }}
                  </span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col" v-if="admin_status">
        <div class="card mb-3 px-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary">Within State</span> <br />
                <span
                  class="ml-3 text-right text-danger"
                  style="font-weight: 500; font-size: 12px"
                >
                  {{ analytics.within_ogun_state.toLocaleString() }}
                </span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span>
                  M. -
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                  >
                    {{ analytics.within_ogun_state_male.toLocaleString() }}
                  </span>
                </span>
                <br />
                <span>
                  F. -
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                  >
                    {{ analytics.within_ogun_state_female.toLocaleString() }}
                  </span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col" v-if="admin_status">
        <div class="card mb-3 px-3 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chart-flex">
              <div class="widget-title text-center">
                <span class="text-primary"> Outside State</span> <br />
                <span
                  class="ml-3 text-right text-danger"
                  style="font-weight: 500; font-size: 12px"
                >
                  {{ analytics.outside_ogun_state.toLocaleString() }}
                </span>
              </div>
              <div
                class="widget-subtitle opacity-7 pl-3"
                style="border-left: 1px solid black"
              >
                <span>
                  M. -
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                  >
                    {{ analytics.outside_ogun_state_male.toLocaleString() }}
                  </span>
                </span>
                <br />
                <span>
                  F. -
                  <span
                    class="ml-3 text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                  >
                    {{ analytics.outside_ogun_state_female.toLocaleString() }}
                  </span>
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col">
        <div class="card mb-3 p-4 widget-chart widget-chart2 text-left">
          <div class="widget-chart-content">
            <div class="widget-chasrt-flex text-center">
              <!-- <div class="widget-title text-center">
                       <span class="text-primary"> Outside  state</span> <br>
                       <span
                           class="ml-3 text-right text-danger"
                           style="font-weight: 500; font-size: 12px"
                         >
                           12
                         </span>
                     </div> -->
              <div class="widget-subtitle opacity-7">
                <span class="text-danger">
                  Pending. -
                  <span
                    class="text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                  >
                    {{ analytics.pending.toLocaleString() }}
                  </span>
                </span>
                <br />
                <span class="text-danger">
                  Approved. -
                  <span
                    class="text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                  >
                    {{ analytics.approved.toLocaleString() }}
                  </span>
                </span>
                <br />
                <span class="text-danger">
                  Declined. -
                  <span
                    class="text-right text-danger"
                    style="font-weight: 500; font-size: 12px"
                  >
                    {{ analytics.declined.toLocaleString() }}
                  </span>
                </span>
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
                School Transfer
              </div>
            </div>
            <div class="card-body">
              <div
                class="alert alert-info"
                v-if="$page.props.auth.user.user_type_id == 3"
              >
                <h5>
                  This page allows you to view and place student into class
                  arms.
                </h5>
              </div>
              <div
                class="alert alert-info"
                v-if="$page.props.auth.user.user_type_id == 1"
              >
                <h5>
                  This page allows you to view and approve all learners transfer
                  application.
                </h5>
              </div>
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session</span>
                    </div>
                    <select
                      @change="
                        getPaginatedSchoolTRansfer(filters);
                        fetchAdmission();
                      "
                      class="form-control custom-select"
                      v-model="filters.ses_id"
                    >
                      <option value="">-- Select --</option>
                      <option
                        v-for="ses_term in session"
                        :key="ses_term.id"
                        :value="ses_term.id"
                      >
                        {{ ses_term.session_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2" v-if="filters.ses_id">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Admission</span>
                    </div>
                    <select
                      @change="
                        getPaginatedSchoolTRansfer(filters);
                        getAnalytics(filters);
                      "
                      class="form-control custom-select"
                      v-model="filters.admission_id"
                    >
                      <option value="">-- Select --</option>
                      <option
                        v-for="adm in admission"
                        :key="adm.id"
                        :value="adm.id"
                      >
                        {{ adm.admission_name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2" v-if="showLga && admin_status">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">LGA</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.lga"
                      @change="
                        getPaginatedSchoolTRansfer(filters);
                        getSchool(filters);
                        getAnalytics(filters);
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
                <div class="col-md-3 mb-2" v-if="admin_status">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_type_id"
                      @change="
                        getPaginatedSchoolTRansfer(filters);
                        getSchool(filters);
                        getAnalytics(filters);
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
                </div>
                <div class="col-md-3 mb-2" v-if="admin_status">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Cat.</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_category"
                      @change="
                        getPaginatedSchoolTRansfer(filters);
                        getSchool(filters);
                        getAnalytics(filters);
                      "
                    >
                      <option value="">-- choose type --</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-3 mb-2" v-if="admin_status">
                  <v-select
                    label="school_name"
                    v-model="filters.school_id"
                    :options="schools"
                    @input="showSchoolInfo(filters)"
                  ></v-select>
                </div>
                <div class="col-md-2 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Status</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.status"
                      @change="
                        getPaginatedSchoolTRansfer(filters);

                        getAnalytics(filters);
                      "
                    >
                      <option value="">-- choose --</option>
                      <option value="pending">Pending</option>
                      <option value="approved">Approved</option>
                      <option value="declined">Declined</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-2 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Class</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.class_id"
                      @change="
                        getPaginatedSchoolTRansfer(filters);
                        getAnalytics(filters);
                      "
                    >
                      <option value="">-- choose --</option>
                      <option v-for="(c, i) in classes" :value="c.id" :key="i">
                        {{ c.name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-2 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">From</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.from"
                      @change="
                        getPaginatedSchoolTRansfer(filters);
                        getAnalytics(filters);
                      "
                    >
                      <option value="">-- choose --</option>
                      <option value="Inside">Inside State</option>
                      <option value="outside">Outside State</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-2 mb-2">
                  <div
                    class="btn-actions-pane-right text-capitalize actions-icon-btn"
                  >
                    <toggle-button
                      v-model="page_cat"
                      @change="getChatData(page_cat)"
                      :labels="{
                        checked: 'Transferred',
                        unchecked: 'All Applicant',
                      }"
                      :color="{ checked: '#7DCE94', unchecked: '#82C7EB' }"
                      :width="80"
                    />
                  </div>
                </div>
                <div class="col-md-2 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      class="form-control"
                    />
                  </div>
                </div>

                <div class="col-md-1 mb-2">
                  <button
                    type="button"
                    class="btn btn-success"
                    @click="getPaginatedSchoolTRansfer(filters)"
                  >
                    Search
                  </button>
                </div>
              </div>

              <div class="row" v-if="page_cat == 'Transferred'">
                <div class="col-md-12">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div
                    class="table-responsive"
                    v-if="school_transfer.data.length"
                  >
                    <table
                      class="table table-sm table-striped table-bordered table-hover"
                    >
                      <thead>
                        <tr>
                          <th>#</th>
                          <th class="text-center">Applicant details</th>
                          <th class="text-center">Previous school</th>
                          <th class="text-center">Status</th>

                          <th class="text-center">Transfer school</th>
                          <th>Admitted Class</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(ap, i) in school_transfer.data" :key="i">
                          <td>{{ i + 1 }}</td>
                          <td>
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    width="42"
                                    height="50"
                                    :src="ap.applicants && ap.applicants.image"
                                    alt=""
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{
                                      ap.applicants &&
                                      ap.applicants.main_user.lname +
                                        " " +
                                        ap.applicants.main_user.fname +
                                        " " +
                                        ap.applicants.main_user.mname
                                    }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{
                                      ap.applicants &&
                                      ap.applicants.main_user.gender
                                    }}
                                  </div>
                                </div>
                                <div class="widget-content-right">
                                  <div
                                    class="badge badge-danger"
                                    v-if="ap.new_learner_id == null"
                                  >
                                    {{
                                      ap.applicants && ap.applicants.learner_id
                                    }}
                                  </div>
                                  <div
                                    class="badge badge-danger"
                                    v-if="ap.new_learner_id != null"
                                  >
                                    {{ ap.new_learner_id }}
                                  </div>
                                </div>
                              </div>
                            </div>
                          </td>
                          <td>
                            <p>
                              <b>Name</b>
                              {{ ap.applicants && ap.applicants.prev_sch_name }}
                            </p>
                            <p class="mb-0">
                              <b>Email</b>
                              {{
                                ap.applicants && ap.applicants.prev_sch_email
                              }}
                            </p>
                            <p class="mb-0">
                              <b>Phone</b>
                              {{
                                ap.applicants && ap.applicants.prev_sch_phone
                              }}
                            </p>
                            <p>
                              <b>Class name</b>
                              {{ ap.class && ap.class.name }}
                            </p>
                          </td>

                          <td
                            class="text-center"
                            style="vertical-align: middle"
                          >
                            {{ ap.session && ap.session.session_name }}
                            <div
                              :class="{
                                'text-info': ap.status == 'pending',
                                'text-danger': ap.status == 'declined',
                                'text-success': ap.status == 'approved',
                              }"
                            >
                              <i
                                class="fa fa-arrow-right fa-2x mt-2 mb-2"
                                aria-hidden="true"
                              ></i>
                              <!-- <i v-if="ap.status == 'declined'" class="fa fa-arrow-left fa-2x mt-2 mb-2" aria-hidden="true"></i> -->
                              <!-- <i v-if="ap.status == 'approved'" class="fa fa-arrow-left-right"></i> -->
                            </div>
                            <span
                              class="badge"
                              :class="{
                                'badge-info': ap.status == 'pending',
                                'badge-danger': ap.status == 'declined',
                                'badge-success': ap.status == 'approved',
                              }"
                            >
                              {{
                                ap.status == "approved"
                                  ? "Ministry Approved"
                                  : ap.status
                              }}
                            </span>
                            <br />
                            <br />
                            <span class="text-dark d-block">
                              Approved :
                              <span>
                                {{
                                  ap?.approved_by
                                    ? JSON.parse(ap?.approved_by)?.fname +
                                      " " +
                                      JSON.parse(ap?.approved_by)?.lname
                                    : "Nill"
                                }}
                              </span>
                            </span>
                          </td>
                          <td>
                            <p>
                              <b>Name</b>
                              {{ ap.school && ap.school.school_name }}
                            </p>
                            <p class="mb-0">
                              <b>Email</b>
                              {{ ap.school && ap.school.school_email }}
                            </p>
                            <p class="mb-0">
                              <b>Phone</b>
                              {{ ap.school && ap.school.school_phone }}
                            </p>
                            <p>
                              <b>Class Sought </b>
                              {{ getClassname(ap) }}
                            </p>

                            <p class="mb-0" v-if="ap.status == 'approved'">
                              <span class="badge badge-warning">Admitted </span>
                            </p>
                          </td>
                          <td>
                            <p>
                              <span v-if="ap.registration"
                                >{{
                                  ap.registration.class_school
                                    .class_description[0].class_programme[0]
                                    .classess[0].name
                                }}
                                {{
                                  ap.registration.class_school
                                    .class_description[0].name
                                }}
                              </span>
                              <span
                                class="text-danger font-weight-bold"
                                v-if="!ap.registration"
                              >
                                Not Placed to Class
                              </span>
                            </p>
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
                                    v-if="
                                      has_permission(
                                        'core.admission.transfer_placement.admin.treat'
                                      )
                                    "
                                    @click="
                                      $bvModal.show('view_result');
                                      current = ap;
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>View applicant result</span>
                                  </button>

                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="
                                      admin_status &&
                                      ap.status == 'pending' &&
                                      has_permission(
                                        'core.admission.transfer_placement.admin.treat'
                                      )
                                    "
                                    @click="
                                      $bvModal.show('add-to-school');
                                      current = ap;
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Admit student</span>
                                  </button>

                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="
                                      admin_status &&
                                      ap.status == 'approved' &&
                                      has_permission(
                                        'core.admission.transfer_placement.admin.treat'
                                      )
                                    "
                                    @click="
                                      $bvModal.show('add-to-school');
                                      current = ap;
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Re Admit student</span>
                                  </button>

                                  <button
                                    v-if="
                                      has_permission(
                                        'core.admission.transfer_placement.admin.login_as'
                                      ) &&
                                      has_permission(
                                        'core.users.students.login_as'
                                      )
                                    "
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      doLoginAs(
                                        ap.applicants && ap.applicants.agent
                                      )
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Login As</span>
                                  </button>
                                  <inertia-link
                                    v-if="
                                      ap.applicants &&
                                      ap.applicants.form_submit_status ==
                                        'completed' &&
                                      has_permission(
                                        'core.admission.transfer_placement.admin.edit_form'
                                      ) &&
                                      filters.school_category == 'public'
                                    "
                                    class="dropdown-item"
                                    :href="
                                      '/admission/transfer_placement/school_transfer/form/' +
                                      ap.applicants.id
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span> Edit Form</span>
                                  </inertia-link>
                                  <inertia-link
                                    v-if="
                                      ap.applicants &&
                                      ap.applicants.form_submit_status ==
                                        'completed' &&
                                      has_permission(
                                        'core.admission.transfer_placement.admin.edit_form'
                                      ) &&
                                      filters.school_category == 'private'
                                    "
                                    class="dropdown-item"
                                    :href="
                                      '/admission/transfer_placement/school_transfer/form-private/' +
                                      ap.applicants.id
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span> Edit Form</span>
                                  </inertia-link>

                                  <button
                                    v-if="
                                      admin_status &&
                                      has_permission(
                                        'core.admission.transfer_placement.admin.treat'
                                      )
                                    "
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="reverseApplicantAdmission(ap.id)"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Reverse Admission</span>
                                  </button>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="
                                      ((admin_status &&
                                        ap.status === 'pending') ||
                                        ap.status === 'declined') &&
                                      has_permission(
                                        'core.admission.transfer_placement.admin.treat'
                                      )
                                    "
                                    @click="changeStatus(ap.id, 'declined')"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Decline</span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    v-if="
                                      !admin_status &&
                                      ap.registration == null &&
                                      ap.status == 'approved' &&
                                      has_permission(
                                        'core.admission.transfer_placement.admin.add_to_class'
                                      )
                                    "
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      current = ap;
                                      $bvModal.show('add-to-class');
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Add to class arm</span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    v-if="
                                      ($page.props.auth.user.user_type_id ===
                                        3 ||
                                        has_permission(
                                          'core.admission.transfer_placement.admin.add_to_class'
                                        )) &&
                                      !admin_status &&
                                      ap.registration == null &&
                                      ap.status == 'approved'
                                    "
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      current = ap;
                                      $bvModal.show('add-to-class');
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Re Add to class arm</span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    v-if="
                                      !ap.registration &&
                                      usertypeId !== 3 &&
                                      $page.props.auth.user.user_type_id !==
                                        3 &&
                                      ap.school.school_category != 'private' &&
                                      has_permission(
                                        'core.admission.transfer_placement.admin.change_admission'
                                      )
                                    "
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      setCurrentStudent(ap);
                                      $bvModal.show('change-addmission');
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Change Addmission</span>
                                  </button>
                                </div>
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
              <div class="row" v-if="page_cat == 'All Applicant'">
                <div class="col-md-12">
                  <VueElementLoading
                    :active="loading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div
                    class="table-responsive"
                    v-if="all_applicant.data.length"
                  >
                    <table
                      class="table table-sm table-striped table-bordered table-hover"
                    >
                      <thead>
                        <tr>
                          <th>#</th>
                          <th class="text-center">Applicant details</th>
                          <th class="text-center">Previous school</th>
                          <th class="text-center">Status</th>

                          <th class="text-center">Transfer school</th>
                          <th>Admitted Class</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(ap, i) in all_applicant.data" :key="i">
                          <td>{{ i + 1 }}</td>
                          <td>
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    width="42"
                                    height="50"
                                    :src="ap.user && ap.user.image"
                                    alt=""
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{
                                      ap.user &&
                                      ap.user.lname +
                                        " " +
                                        ap.user.fname +
                                        " " +
                                        ap.user.mname
                                    }}
                                  </div>
                                  <div class="widget-subheading">
                                    {{ ap.user && ap.user.gender }}
                                  </div>
                                </div>
                                <div class="widget-content-right">
                                  <div
                                    class="badge badge-danger"
                                    v-if="ap.new_learner_id == null"
                                  >
                                    {{ ap.learner_id }}
                                  </div>
                                  <div
                                    class="badge badge-danger"
                                    v-if="ap.new_learner_id != null"
                                  >
                                    {{ ap.new_learner_id }}
                                  </div>
                                </div>
                              </div>
                            </div>
                          </td>
                          <td>
                            <p>
                              <b>Name</b>
                              {{ ap.prev_sch_name }}
                            </p>
                            <p class="mb-0">
                              <b>Email</b>
                              {{ ap.prev_sch_email }}
                            </p>
                            <p class="mb-0">
                              <b>Phone</b>
                              {{ ap.prev_sch_phone }}
                            </p>
                            <p>
                              <b>Class name</b>
                              {{ ap.class && ap.class.name }}
                            </p>
                          </td>

                          <td
                            class="text-center"
                            style="vertical-align: middle"
                          >
                            {{ ap.session && ap.session.session_name }}
                            <div
                              :class="{
                                'text-info':
                                  ap.transfer_placement.status == 'pending',
                                'text-danger':
                                  ap.transfer_placement.status == 'declined',
                                'text-success':
                                  ap.transfer_placement.status == 'approved',
                              }"
                            >
                              <i
                                class="fa fa-arrow-right fa-2x mt-2 mb-2"
                                aria-hidden="true"
                              ></i>

                              <!-- <i v-if="ap.status == 'declined'" class="fa fa-arrow-left fa-2x mt-2 mb-2" aria-hidden="true"></i> -->
                              <!-- <i v-if="ap.status == 'approved'" class="fa fa-arrow-left-right"></i> -->
                            </div>
                            <span
                              class="badge"
                              :class="{
                                'badge-info':
                                  ap.transfer_placement.status == 'pending',
                                'badge-danger':
                                  ap.transfer_placement.status == 'declined',
                                'badge-success':
                                  ap.transfer_placement.status == 'approved',
                              }"
                            >
                              {{
                                ap.transfer_placement.status == "approved"
                                  ? "Ministry Approved"
                                  : ap.transfer_placement.status
                              }}
                            </span>
                            <br />
                            <br />
                            <span class="text-dark d-block">
                              Approved :
                              <span>
                                {{
                                  ap?.approved_by
                                    ? JSON.parse(ap?.approved_by)?.fname +
                                      " " +
                                      JSON.parse(ap?.approved_by)?.lname
                                    : "Nill"
                                }}
                              </span>
                            </span>
                          </td>
                          <td>
                            <p>
                              <b>Name</b>
                              {{
                                ap.transfer_placement.school &&
                                ap.transfer_placement.school.school_name
                              }}
                            </p>
                            <p class="mb-0">
                              <b>Email</b>
                              {{
                                ap.transfer_placement.school &&
                                ap.transfer_placement.school.school_email
                              }}
                            </p>
                            <p class="mb-0">
                              <b>Phone</b>
                              {{
                                ap.transfer_placement.school &&
                                ap.transfer_placement.school.school_phone
                              }}
                            </p>
                            <p>
                              <b>Class Sought </b>
                              {{ getClassname(ap) }}
                            </p>

                            <p class="mb-0" v-if="ap.status == 'approved'">
                              <span class="badge badge-warning">Admitted </span>
                            </p>
                          </td>
                          <td>
                            <p>
                              <span v-if="ap.transfer_placement.registration"
                                >{{
                                  ap.transfer_placement.registration
                                    .class_school.class_description[0]
                                    .class_programme[0].classess[0].name
                                }}
                                {{
                                  ap.transfer_placement.registration
                                    .class_school.class_description[0].name
                                }}
                              </span>
                              <span
                                class="text-danger font-weight-bold"
                                v-if="!ap.transfer_placement.registration"
                              >
                                Not Placed to Class
                              </span>
                            </p>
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
                                  <!-- <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      $bvModal.show('view_result');
                                      current = ap;
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>View applicant result</span>
                                  </button> -->

                                  <!-- <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="
                                      admin_status &&
                                      ap.status == 'pending' &&
                                      $page.props.auth.user.user_type_id == 1 &&
                                      $page.props.auth.user.ministry_staff
                                        .staff_type != 'zonal'
                                    "
                                    @click="
                                      $bvModal.show('add-to-school');
                                      current = ap;
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Admit student</span>
                                  </button> -->

                                  <!-- <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="
                                      admin_status && ap.status == 'approved'
                                    "
                                    @click="
                                      $bvModal.show('add-to-school');
                                      current = ap;
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Re Admit student</span>
                                  </button> -->

                                  <button
                                    v-if="
                                      $page.props.auth.user.user_type_id == 1 &&
                                      $page.props.auth.user.ministry_staff
                                        .staff_type != 'zonal' &&
                                      has_permission(
                                        'core.users.students.login_as'
                                      )
                                    "
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="doLoginAs(ap.agent)"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Login As</span>
                                  </button>
                                  <!-- <inertia-link
                                    v-if="
                                      ap.form_submit_status == 'completed' &&
                                      $page.props.auth.user.user_type_id == 1
                                    "
                                    class="dropdown-item"
                                    :href="
                                      '/admission/transfer_placement/school_transfer/form/' +
                                      ap.id
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span> Edit Form</span>
                                  </inertia-link> -->

                                  <!-- <button
                                    v-if="
                                      admin_status &&
                                      $page.props.auth.user.user_type_id == 1 &&
                                      $page.props.auth.user.ministry_staff
                                        .staff_type != 'zonal'
                                    "
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="reverseApplicantAdmission(ap.id)"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Reverse Admission</span>
                                  </button>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="
                                      (admin_status &&
                                        ap.status == 'pending') ||
                                      ap.status == 'declined'
                                    "
                                    @click="changeStatus(ap.id, 'declined')"
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Decline</span>
                                  </button> -->
                                </div>
                                <!-- <div>
                                  <button
                                    type="button"
                                    v-if="
                                      !admin_status &&
                                      ap.transfer_placement.registration ==
                                        null &&
                                      ap.status == 'approved'
                                    "
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      current = ap;
                                      $bvModal.show('add-to-class');
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Add to class arm</span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    v-if="
                                      !(
                                        !admin_status &&
                                        ap.transfer_placement.registration ==
                                          null &&
                                        ap.status == 'approved'
                                      )
                                    "
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      current = ap;
                                      $bvModal.show('add-to-class');
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Re Add to class arm</span>
                                  </button>
                                </div> -->
                                <!-- <div>
                                  <button
                                    type="button"
                                    v-if="!ap.transfer_placement.registration"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      setCurrentStudent(ap);
                                      $bvModal.show('change-addmission');
                                    "
                                  >
                                    <i class="dropdown-icon lnr-inbox"></i>
                                    <span>Change Addmission</span>
                                  </button>
                                </div> -->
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
            </div>
            <div class="card-footer" v-if="page_cat == 'Transferred'">
              <pagination
                :links="school_transfer.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
            <div class="card-footer" v-if="page_cat == 'All Applicant'">
              <pagination
                :links="all_applicant.links"
                v-on:fetchDataFrom="getNextPage($event)"
              ></pagination>
            </div>
          </div>
        </div>
        <!-- Modals -->
        <b-modal
          size="lg"
          id="view_result"
          title="View Result upload  "
          hide-footer
        >
          <div class="card">
            <div class="card-body">
              <embed style="width: 100%" :src="current.result_uploaded" />
            </div>
          </div>
        </b-modal>
        <b-modal
          size="lg"
          id="add-to-school"
          title="Manage applicant transfer request"
          hide-footer
        >
          <Create
            :my_modal="$bvModal"
            @created="getPaginatedSchoolTRansfer(filters, currentLink)"
            :current="current"
          />
        </b-modal>
        <b-modal
          size="lg"
          id="add-to-class"
          title="Manage applicant transfer request"
          hide-footer
        >
          <AddtoClass
            :apptypeId="6"
            :apptypeIdPrivate="8"
            :my_modal="$bvModal"
            @created="getPaginatedSchoolTRansfer(filters, currentLink)"
            :current="current"
          />
        </b-modal>
        <b-modal
          size="lg"
          id="change-addmission"
          title="Manage applicant transfer request"
          hide-footer
        >
          <ChangeAddmission
            :my_modal="$bvModal"
            :payload="payload"
            @admission-changed="
              getPaginatedSchoolTRansfer(filters, currentLink)
            "
          />
        </b-modal>
      </div>
    </transition>
  </div>
</template>

<script>
import Create from "../Create";
import AddtoClass from "../AddtoClass";
import ChangeAddmission from "../ChangeAddmission";
import VueElementLoading from "vue-element-loading";
import vSelect from "vue-select";
import Pagination from "@/Layout/Components/Pagination";
import { library } from "@fortawesome/fontawesome-svg-core";
import { ToggleButton } from "vue-js-toggle-button";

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
    Pagination,

    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    Create,
    "v-select": vSelect,
    AddtoClass,
    ChangeAddmission,
    ToggleButton,
  },
  data() {
    return {
      heading: "Admin School Transfer",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_min_staff: null,
      school_transfer: { data: {} },
      all_applicant: { data: {} },
      user_types: {},
      current: {},
      filters: {},
      classes: {},
      sts: false,
      lgas: [],
      loading: false,
      analytics: {
        total: 0,
        total_male: 0,
        total_female: 0,
        declined: 0,
        approved: 0,
        pending: 0,
        outside_ogun_state: 0,
        outside_ogun_state_male: 0,
        outside_ogun_state_female: 0,
        within_ogun_state: 0,
        within_ogun_state_male: 0,
        within_ogun_state_female: 0,
      },
      school_type: {},
      localGovt: {},
      session: [],
      currentLink: "",
      load_analytics: false,
      schools: [],
      admin_status: true,
      showLga: false,
      admission: {},
      payload: {},
      page_cat: "",
      userTypeId: "",
    };
  },
  methods: {
    setOldaddm(data) {
      // console.log(data);
      this.filters.old_addmission_name = data;
    },
    setCurrentStudent(data) {
      const payload = {
        current_student: data,
        current_session: this.filters.ses_id,
        addmission: this.admission,
        old_addmission_id: this.filters.admission_id,
        old_addmission_name: this.filters.old_addmission_name,
      };
      this.payload = payload;
    },
    getSchool(filters = null) {
      if (filters != null) filters.school_type = filters.school_type_id;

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
    getClassname(d) {
      if (d.class_school) {
        if (d.class_school.class_description) {
          return (
            d.class_school.class_description[0].class_programme[0].classess[0]
              .name +
            " " +
            d.class_school.class_description[0].name
          );
        }
      }
      return "Not-set";
    },
    // method to get all sessions
    getPaginatedSchoolTRansfer(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : route("admission.transfer_placement.admin_report.all");
      axios
        .post(uri, { filters: this.filters, school_transfer: true })
        .then((res) => {
          this.school_transfer = res.data;
          console.log(this.school_transfer);
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getPaginatedSchoolTRansferAllApplicant(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : route(
            "admission.transfer_placement.admin_report.fetch_all_applicant_report"
          );
      axios
        .post(uri, { filters: this.filters, school_transfer: true })
        .then((res) => {
          this.all_applicant = res.data;

          // this.school_transfer = res.data;
          // console.log(this.school_transfer);
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    reverseApplicantAdmission(id) {
      this.$swal({
        icon: "warning",
        title: `Reverse  admission`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, (this action is irreversable!)",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .put(
              this.route(
                "admission.transfer_placement.admin_report.reverse_admission"
              ),
              {
                id,
              }
            )
            .then((res) => {
              toastr.success("Action successful");
              this.getPaginatedSchoolTRansfer(this.filters);
            })
            .catch((err) => {
              if (err.response.status == 400) {
                return this.$swal(
                  "Error",
                  "Network Issue.Pls try again ",
                  "error"
                );
              }
              this.$swal(
                "Error",
                "Something went wrong, please try again later ",
                "error"
              );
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
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    getCurrent(data) {
      this.current = data;
    },
    changeStatus(id, status) {
      this.$swal({
        icon: "warning",
        title: `Change status to ${status}`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes, (this action is irreversable!)",

        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.loading = true;
          axios
            .put(
              this.route(
                "admission.transfer_placement.admin_report.change_status"
              ),
              {
                id,
                status,
              }
            )
            .then((res) => {
              toastr.success("Status updated successfully");
              this.getPaginatedSchoolTRansfer(this.filters);
            })
            .catch((err) => {
              if (err.response.status == 400) {
                return this.$swal(
                  "Error",
                  "Network Issue.Pls try again ",
                  "error"
                );
              }
              this.$swal(
                "Error",
                "Something went wrong, please try again later ",
                "error"
              );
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
    getChatData(page_cat) {
      if (page_cat != null) {
        if (page_cat == true) {
          this.page_cat = "Transferred";
          page_cat = "Transferred";
          this.getPaginatedSchoolTRansfer(this.filter);
        } else {
          this.page_cat = "All Applicant";
          page_cat = "All Applicant";
          this.getPaginatedSchoolTRansferAllApplicant(this.filter);
        }
      }
    },

    // method to get the next page of items
    getNextPage(k) {
      this.currentLink = k;
      this.getPaginatedSchoolTRansfer(this.filter, k);
      this.getPaginatedSchoolTRansferAllApplicant(this.filter, k);
    },
    setCurrentUser(user) {
      this.current_min_staff = user;
    },
    getSchoolTfiltersype() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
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

    getAnalytics(filters = null) {
      this.load_analytics = true;
      axios
        .post(
          this.route("admission.transfer_placement.admin_report.analytics"),
          { filters: this.filters, school_transfer: true }
        )
        .then((res) => {
          this.analytics = res.data[0];
          this.load_analytics = false;
        })
        .catch((err) => {})
        .finally(() => {
          this.load_analytics = false;
        });
    },

    getClass() {
      this.load_analytics = true;

      let url = this.route("api.get_high_class");
      axios
        .get(url)
        .then((res) => {
          this.classes = res.data.data;
          this.load_analytics = false;
        })
        .catch((err) => {
          this.load_analytics = false;
        });
    },

    getAllSession() {
      this.loading = true;
      axios
        .get(this.route("api.all_sessions"))
        .then((res) => {
          this.session = res.data;
          this.filters.ses_id = this.$page.props.active_session.session.id;
          this.fetchAdmission();
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    fetchAdmission() {
      axios
        .post(
          route("admission.particular-admission", {
            session_id: this.filters.ses_id,
            apptype_id: [6, 8],
          })
        )
        .then((res) => {
          this.admission = res.data.admissions;
        })
        .catch((error) => {
          console.error("Error fetching admissions:", error);
        });
    },
    showSchoolInfo(data) {
      this.getPaginatedSchoolTRansfer(this.filters);
      this.getPaginatedSchoolTRansferAllApplicant(this.filters);
      this.getAnalytics(this.filters);
    },
  },
  computed: {},
  mounted() {
    this.userTypeId = this.$page.props.auth.user.user_type_id;

    this.admin_status = 1 == this.$page.props.auth.user.user_type_id;
    if (!this.admin_status)
      this.filters.school_id = this.$page.props.auth.school;

    this.filters.ses_id = this.$page.props.active_session.session_id;
    if (this.$page.props.auth.user.ministry_staff) {
      this.showLga =
        "administrative" ==
        this.$page.props.auth.user.ministry_staff.staff_type;
    }
    this.getClass();
    this.getSchool(this.filters);
    this.getAllSession();
    this.getSchoolTfiltersype();
    this.getPaginatedSchoolTRansfer();
    this.fetchMoestLgas();
    this.getAnalytics();
    this.page_cat = "Transferred";
  },
};
</script>

<style>
</style>
