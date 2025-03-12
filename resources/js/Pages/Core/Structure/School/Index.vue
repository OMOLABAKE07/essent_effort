<template>
  <div>
    <div class="app-inner-layout">
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div class="row">
        <VueElementLoading
          :active="analytics_loading"
          spinner="line-scale"
          color="var(--primary)"
        />
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Total</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_school }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_aprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_uprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv.Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_active_aprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv.Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_active_uprivate }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Pry.</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_primary }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_primary_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_primary_aprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_primary_uprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv.Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_primary_aprivate_active }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv.Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_primary_uprivate_active }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Jnr</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_junior }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_junior_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_junior_aprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_junior_uprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv.Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_junior_aprivate_active }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv.Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_junior_uprivate_active }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Snr.</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_senior }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_senior_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_senior_aprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_senior_uprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv. Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_senior_aprivate_active }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv. Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_senior_uprivate_active }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Cmb.</span>
                  <span class="widget-numbers text-dark">
                    {{ school_analytics.total_combine }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Pub. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_combine_public }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_combine_aprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_combine_uprivate }}
                    </span>
                  </span>
                  <br />
                  <span>
                    A.Priv. Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_combine_aprivate_active }}
                    </span>
                  </span>
                  <br />
                  <span>
                    U.Priv.Actv. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ school_analytics.total_combine_uprivate_active }}
                    </span>
                  </span>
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
                School Information
                <span
                  class="position-absolute"
                  style="right: 10%"
                  v-if="generatingCode"
                >
                  Generating Code
                  <span class="text-danger fa fa-spinner fa-spin"></span>
                </span>
              </div>
              <div
                class="btn-actions-pane-right actions-icon-btn"
                v-if="
                  has_permission('core.structure.school.create') ||
                  has_permission('core.structure.school.generate_code')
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
                      @click="$bvModal.show('create-school')"
                      v-if="has_permission('core.structure.school.create')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Create School</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('upload-school')"
                      v-if="has_permission('core.structure.school.create')"
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Upload School</span>
                    </button>
                  </div>
                  <div>
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="generateCodeForSchool()"
                      v-if="
                        has_permission('core.structure.school.generate_code')
                      "
                    >
                      <i class="dropdown-icon lnr-inbox"></i>
                      <span>Generate School Code</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3 px-4 my-4">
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
                <div class="col-md-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Type</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.school_type_id"
                      @change="
                        getPaginatedSchools(filters);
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
                      @keyup="getPaginatedSchools(filters)"
                      placeholder="Search by school name"
                    />
                  </div>
                </div>
                <div class="col-md-2 my-3">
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
              <div class="table-responsive">
                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <table
                  class="align-middle my-3 table table-borderless table-striped table-hover m-2"
                >
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="25%">School Details</th>
                      <!-- <th width="15%">School Admin Info</th> -->
                      <th width="15%">School Owner Info</th>
                      <th width="15%">School Head Info</th>
                      <th width="5%">Status</th>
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
                                :src="
                                  dt.school_logo + '?timestamp=' + Date.now()
                                "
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
                                <br />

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
                              </div>

                              <!-- <div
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
                              </div> -->
                            </div>
                            <div class="widget-content-right">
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

                      <!-- <td>
                        <div class="widget-content p-0" v-if="dt.userid">
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="dt.image + '?timestamp=' + Date.now()"
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{ dt.lname + " " + dt.fname + " " + dt.mname }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.email }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt.phone }}
                                <div class="badge badge-danger">
                                  {{ dt.userid }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="alert alert-danger" v-else>
                          <p>School Admin not set</p>
                        </div>
                      </td> -->
                      <td>
                        <div
                          class="widget-content p-0"
                          v-if="
                            dt.sch_owner_info_fname && dt.sch_owner_info_lname
                          "
                        >
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="
                                  dt?.sch_owner_info_image +
                                  '?timestamp=' +
                                  Date.now()
                                "
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  dt?.sch_owner_info_lname +
                                  " " +
                                  dt?.sch_owner_info_fname +
                                  " " +
                                  dt?.sch_owner_info_mname
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt?.sch_owner_info_email }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt?.sch_owner_info_phone }}
                                <div class="badge badge-danger">
                                  {{ dt?.sch_owner_info_userid || "Nill" }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="alert alert-danger" v-else>
                          <p>Set School Owner Info</p>
                        </div>
                      </td>
                      <td>
                        <div
                          class="widget-content p-0"
                          v-if="
                            dt.school_head_info_fname &&
                            dt.school_head_info_lname
                          "
                        >
                          <div class="widget-content-wrapper">
                            <div class="widget-content-left mr-3">
                              <img
                                width="42"
                                height="50"
                                :src="
                                  dt?.school_head_info_image +
                                  '?timestamp=' +
                                  Date.now()
                                "
                                alt=""
                                class="rounded"
                              />
                            </div>
                            <div class="widget-content-left">
                              <div class="widget-heading">
                                {{
                                  dt?.school_head_info_lname +
                                  " " +
                                  dt?.school_head_info_fname +
                                  " " +
                                  dt?.school_head_info_mname
                                }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt?.school_head_info_email }}
                              </div>
                              <div class="widget-subheading">
                                {{ dt?.school_head_info_phone }}
                                <br />
                                <div class="badge badge-danger">
                                  {{ dt?.school_head_info_userid || "Nill" }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="alert alert-danger" v-else>
                          <p>School Head not set</p>
                        </div>
                      </td>

                      <td class="">
                        <div
                          class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{
                            'badge-success': dt.status == 'active',
                            'badge-danger': dt.status == 'inactive',
                          }"
                        >
                          {{ dt.status }}
                        </div>
                      </td>
                      <td class="">
                        <div
                          class="btn-actions-pane-right actions-icon-btn"
                          v-if="
                            has_permission('core.structure.school.delete') ||
                            has_permission(
                              'core.structure.school.manage_class'
                            ) ||
                            has_permission('core.structure.school.update')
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
                            <div
                              v-if="
                                has_permission(
                                  'core.structure.school.manage_class'
                                )
                              "
                            >
                              <inertia-link
                                :href="
                                  route('core.structure.school.manage.class', {
                                    school_id: dt.schid,
                                  })
                                "
                                class="dropdown-item"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Manage School Classes</span>
                              </inertia-link>
                            </div>
                            <div v-if="dt.userid">
                              <div
                                v-if="
                                  dt.public_key != null &&
                                  dt.private_key != null
                                "
                              >
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('view-keys');
                                    current = dt;
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>View keys</span>
                                </button>
                              </div>
                              <div v-else>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="generateKeys(dt.schid)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Generate keys</span>
                                </button>
                              </div>
                            </div>

                            <div
                              v-if="
                                has_permission(
                                  'core.structure.school.upload_logo'
                                )
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrent(dt);
                                  $bvModal.show('upload-school-logo');
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Upload School logo</span>
                              </button>
                            </div>

                            <div
                              v-if="
                                has_permission(
                                  'core.structure.school.admin.index'
                                ) && dt.school_code
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrent(dt);
                                  $bvModal.show('school-admin');
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Manage School Admin</span>
                              </button>
                            </div>
                            <div v-else class="text-danger font-weight-bold">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="generateCodeForSchool()"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span class="text-danger font-weight-bold"
                                  >Generate School Code First</span
                                >
                              </button>
                            </div>

                            <div
                              v-if="
                                has_permission('core.structure.school.update')
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  setCurrent(dt);
                                  $bvModal.show('edit-school');
                                "
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Edit School</span>
                              </button>
                            </div>
                            <div
                              v-if="
                                has_permission(
                                  'core.structure.school.require_cerificate'
                                )
                              "
                            >
                              <div v-if="dt.required_certificate == 'no'">
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="changeCertificateValue(dt, 'yes')"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Require Certificate</span>
                                </button>
                              </div>
                              <div v-else>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="changeCertificateValue(dt, 'no')"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Do not require certificate</span>
                                </button>
                              </div>
                            </div>

                            <div
                              v-if="
                                has_permission('core.structure.school.delete')
                              "
                            >
                              <button
                                type="button"
                                tabindex="5"
                                class="dropdown-item"
                                @click="deleteSchool(dt.schid, dt)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Delete School</span>
                              </button>
                            </div>

                            <div
                              v-if="
                                has_permission(
                                  'core.structure.school.update'
                                ) && dt.status == 'active'
                              "
                            >
                              <button
                                type="button"
                                tabindex="5"
                                class="dropdown-item"
                                @click="deactivateSchool(dt.schid, dt)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Deactivate School</span>
                              </button>
                            </div>

                            <div
                              v-if="
                                has_permission(
                                  'core.structure.school.update'
                                ) && dt.status == 'inactive'
                              "
                            >
                              <button
                                type="button"
                                tabindex="5"
                                class="dropdown-item"
                                @click="activateSchool(dt.schid, dt)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Activate School</span>
                              </button>
                            </div>

                            <div v-if="dt.cert_id != null">
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="clearRecord(dt)"
                              >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span>Clear school certificate record</span>
                              </button>
                            </div>
                            <div
                              v-if="
                                has_permission(
                                  'core.structure.school.manage_placement_approval'
                                ) &&
                                dt.school_category == 'private' &&
                                dt.school_type_id == 1
                              "
                            >
                              <div v-if="dt.approval_status == 'ineligible'">
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="changeStatus(dt.schid, 'eligible')"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Approve for placement</span>
                                </button>
                              </div>
                              <div v-else>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="changeStatus(dt.schid, 'ineligible')"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Disapprove for placement</span>
                                </button>
                              </div>
                            </div>
                            <div
                              v-if="
                                has_permission(
                                  'core.structure.school.certificate'
                                )
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <a
                                  target="_blank"
                                  :href="
                                    '/core/structure/school/certificate/create_entry/' +
                                    dt.school_code
                                  "
                                  class="text-decoration-none"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>View certificate</span>
                                </a>
                              </button>
                            </div>
                            <div
                              v-if="
                                dt?.school_type_id == 3 ||
                                dt?.school_type_id == 4
                              "
                            >
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                              >
                                <a
                                  target="_blank"
                                  :href="`/wassce-list-certificate/${dt.state_lga_id}/${dt.school_category}/${dt.school_type_id}/${dt.schid}/${$page?.props?.active_session?.id}`"
                                  class="text-decoration-none"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>View Wassce certificate</span>
                                </a>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>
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

      <b-modal id="upload-school-logo" hide-footer title="Upload School logo">
        <UploadSchooLogo
          :my_modal="this.$bvModal"
          :school="current"
          @school-logo-uploaded="getPaginatedSchools(filters)"
        />
      </b-modal>
      <!-- create Schoolmodal -->
      <b-modal id="create-school" hide-footer title="Create School" size="lg">
        <CreateSchool
          :my_modal="this.$bvModal"
          :data="used_by"
          :lgas="localGovt"
          :school_adm_cat="school_adm_cat"
          @school-created="getPaginatedSchools(filters)"
        />
      </b-modal>
      <!-- create abbreviation model -->
      <b-modal
        size="lg"
        id="abbreviation_form"
        hide-footer
        :title="'Set School Abbreviation ' + current.school_name"
      >
        <Abbreviation
          :my_modal="this.$bvModal"
          :data="current"
          @abbr-created="getPaginatedSchools(filters)"
        />
      </b-modal>
      <!-- edit School modal -->
      <b-modal id="edit-school" hide-footer title="Edit School" size="lg">
        <EditSchool
          :my_modal="this.$bvModal"
          :current_school="current"
          @school-updated="getPaginatedSchools(filters)"
        />
      </b-modal>

      <!-- Manage School Admin -->
      <b-modal
        id="school-admin"
        hide-footer
        title="Manage School Admin"
        size="lg"
      >
        <SchoolAdminUser
          :my_modal="this.$bvModal"
          :school="current"
          @school-admin-detached="getPaginatedSchools"
        />
      </b-modal>

      <b-modal id="upload-school" hide-footer title="Upload " size="lg">
        <UploadSchool
          :my_modal="this.$bvModal"
          :lgas="localGovt"
          :school_adm_cat="school_adm_cat"
          :school_type="school_type"
          @school_uploaded="getPaginatedSchools"
        />
      </b-modal>
      <b-modal id="view-keys" size="lg" hide-footer title="School Keys Info ">
        <ViewKeys
          :my_modal="this.$bvModal"
          :current="current"
          @done="getPaginatedSchools"
        />
      </b-modal>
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
import CreateSchool from "./Partials/CreateSchool";
import Abbreviation from "./Partials/Abbreviation";
import ViewKeys from "./Partials/ViewKeys";
import EditSchool from "./Partials/EditSchool";
import UploadSchool from "./Partials/UploadSchool";
import UploadSchooLogo from "./Partials/UploadLogo";
import Pagination from "@/Layout/Components/Pagination";
import SchoolAdminUser from "./Admin/Index";
import { library } from "@fortawesome/fontawesome-svg-core";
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
    Abbreviation,
    ViewKeys,
    Sparkline,
    PageTitle,
    VueElementLoading,
    Pagination,
    CreateSchool,
    EditSchool,
    SchoolAdminUser,
    UploadSchool,
    UploadSchooLogo,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "School Information ",
    subheading: "",
    icon: "pe-7s-study icon-gradient bg-ripe-malin",

    school_analytics: {},
    lgas: {},
    school_adm_cat: {},
    school_type: {},
    localGovt: {},
    current_batch: {},
    filters: {},
    generatingCode: false,
    lgaLoading: false,
    loading: false,
    analytics_loading: false,
    current: {},
    form: {},
    used_by: {},
    schools: {},
    admCat: {},
  }),
  props: {},
  methods: {
    setCurrent(cur) {
      this.current = cur;
    },
    getPaginatedSchools(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.route("core.structure.school.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          if (res.data.status) {
            this.schools = res.data.data;
          }
        })
        .catch((err) => {})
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
    fetchMoestLgas() {
      let url = this.route("api.get_moest_lga");
      axios.get(url).then((res) => {
        this.localGovt = res.data;
      });
    },
    getNextPage(k) {
      this.getPaginatedSchools(this.filters, k);
    },

    deleteSchool(id, data) {
      this.$swal({
        icon: "warning",
        title: `Delete ${data.school_name}`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        position: "top-end",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.$swal({
            icon: "error",
            title: `You are about to delete ${data.school_name}`,
            text: "All data in this school (students, teachers, result etc.) will be lost. Do you still want to continue? ",
            type: "danger",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {
            if (result.value) {
              this.$swal({
                icon: "warning",
                title: `You are about to delete ${data.school_name} and clear all data`,
                text: "This action is irreversible. Are you sure about this?",
                type: "warning",
                position: "bottom-start",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
              }).then((result) => {
                if (result.value) {
                  this.loading = true;
                  axios
                    .delete("../structure/school/delete/" + id)
                    .then((res) => {
                      toastr.success("School Deleted Successfully");
                      this.getPaginatedSchools(this.filters);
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
              this.$swal("Cancelled", "Operation Cancelled", "info");
              this.loading = false;
            }
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    deactivateSchool(id, data) {
      this.$swal({
        icon: "warning",
        title: `Deactivate ${data.school_name}`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        position: "top-end",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.$swal({
            icon: "error",
            title: `You are about to deactivate ${data.school_name}`,
            text: "School will be deactivate. Do you still want to continue? ",
            type: "danger",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {
            if (result.value) {
              this.$swal({
                icon: "warning",
                title: `You are about to deactivate ${data.school_name} `,
                text: "This action will make school inactive. Are you sure about this?",
                type: "warning",
                position: "bottom-start",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
              }).then((result) => {
                if (result.value) {
                  this.loading = true;
                  axios
                    .put("../structure/school/deactivate/" + id)
                    .then((res) => {
                      toastr.success("School Deleted Successfully");
                      this.getPaginatedSchools(this.filters);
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
              this.$swal("Cancelled", "Operation Cancelled", "info");
              this.loading = false;
            }
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    activateSchool(id, data) {
      this.$swal({
        icon: "warning",
        title: `Aactivate ${data.school_name}`,
        text: "Are you sure you want to Perform this operation ? ",
        type: "warning",
        position: "top-end",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          axios
            .put("../structure/school/activate/" + id)
            .then((res) => {
              toastr.success("School Activated Successfully");
              this.getPaginatedSchools(this.filters);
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
    },
    changeStatus(id, status) {
      this.$swal({
        icon: "warning",
        title: `Change School Approval status to ${status} for Placement`,
        text: "Are you sure you want to Perform this operation ? ",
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
          axios
            .put(this.route("core.structure.school.change_approval_status"), {
              id,
              status,
            })
            .then((res) => {
              toastr.success("School Approval status changed successfully");
              this.getPaginatedSchools(this.filters);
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
    },
    clearRecord(data) {
      this.$swal({
        icon: "warning",
        title: `Clear School Certificate record `,
        text: "Are you sure you want to Perform this operation ? ",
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
          axios
            .put(this.route("core.structure.school.clear_cert_record"), data)
            .then((res) => {
              toastr.success("Certificate record cleared successfully");
              this.getPaginatedSchools(this.filters);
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
    },
    changeCertificateValue(data, status) {
      this.$swal({
        icon: "warning",
        title: `Change School Certificate status to ${status}`,
        text: "Are you sure you want to Perform this operation ? ",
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
          let payload = {
            id: data.schid,
            status,
          };
          axios
            .put(
              this.route("core.structure.school.change_certificate_status"),
              payload
            )
            .then((res) => {
              toastr.success("School Certificate status changed successfully");
              this.getPaginatedSchools(this.filters);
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
    },
    generateKeys(id) {
      this.$swal({
        icon: "warning",
        title: "Generate School Keys",
        text: "Are you sure you want to Perform this operation ? ",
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
          axios
            .post("../structure/school/generate-keys/" + id)
            .then((res) => {
              toastr.success("School Keys Generated Successfully");
              this.getPaginatedSchools(this.filters);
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
    },

    generateCodeForSchool() {
      this.$swal({
        icon: "warning",
        title: "Generate School Code",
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
          this.generatingCode = true;
          let url = this.route("core.structure.school.generate_code");
          axios
            .get(url)
            .then((res) => {
              toastr["success"](
                "School Code Generated Successfully",
                "Success"
              );
              this.getPaginatedSchools(this.filters);
            })
            .catch((err) => {
              this.$swal("Error", "Error Generating School Code", "error");
            })
            .finally(() => {
              this.generatingCode = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    downloadCodeForSchool() {
      axios({
        url: "/school/download",
        method: "post",
        data: this.filter,
        responseType: "blob",
      })
        .then((res) => {
          var fileURL = window.URL.createObjectURL(new Blob([res.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute(
            "download",
            this.$page.props.active_session.session_name + "_schools.xlsx"
          );
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {
          this.loading = false;
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getAnalytics(filters = null) {
      this.analytics_loading = true;
      axios
        .post(this.route("core.structure.school.analytics"), {
          filters: filters,
        })
        .then((res) => {
          this.school_analytics = res.data.data;
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
          this.analytics_loading = false;
        });
    },

    excelExport(filters) {
      this.loading = true;
      axios
        .get(
          this.route("core.structure.school.export_to_excel", {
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
          link.setAttribute("download", "School_List" + ".xlsx");
          document.body.appendChild(link);
          link.click();
        })
        .catch((err) => {
          // console.log(err);
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.fetchMoestLgas();
    this.getAnalytics();
    this.getPaginatedSchools();
    this.getSchoolType();
    this.getSchoolAdmissionCategory();
    console.log(this.$page?.props?.active_session?.id);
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

.widget-content-right .badge-warning {
  background-color: #c5931a !important;
}
</style>
