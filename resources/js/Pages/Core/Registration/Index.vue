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
        <div class="col-md-3">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div>
                <div class="widget-title text-center">
                  <h2 class="text-dark">{{ analyticsData.classes }}</h2>
                  <span class="text-primary"> Classes</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div>
                <div class="widget-title text-center">
                  <h2 class="text-dark">
                    {{
                      analyticsData.students &&
                      analyticsData.students.allStudent
                    }}
                  </h2>
                  <span class="text-primary">Students</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div>
                <div class="widget-title text-center">
                  <h2 class="text-dark">
                    {{ analyticsData.students && analyticsData.students.male }}
                  </h2>
                  <span class="text-primary">Male</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div>
                <div class="widget-title text-center">
                  <h2 class="text-dark">
                    {{
                      analyticsData.students && analyticsData.students.female
                    }}
                  </h2>
                  <span class="text-primary">Female</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Student Registration Manager
              </div>
              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn px-3"
              >
                <button
                  v-if="filters.class_school_id"
                  @click="printReg"
                  class="btn btn-success float-left px-5 mb-3 mt-2"
                >
                  Print Class Register
                </button>
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                  class="ml-2"
                >
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button
                    v-if="(has_permission(
                      'core.structure.school.manage.add_student_to_class'
                    ))"
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="$bvModal.show('add-to-class')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>Add Student to Class</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="col-md-4 mt-2">
              <!-- v-if="
                migrate &&
                this.$page.props.auth.school.school_category == 'public'
              " -->
              <!-- <button @click="migrateStudent()" class="btn btn-success">
                Register All Student to Current Term
              </button> -->
              <!-- -->
              <a
                v-if="
                  (userHasPermission(
                    'core.structure.registration.admin.view_wassce_list'
                  ) &&
                    $page?.props?.auth?.school?.school_type_id == 3) ||
                  $page?.props?.auth?.school?.school_type_id == 4 ||
                  $page?.props?.auth?.school?.school_type_id == 5
                "
                :href="`/wassce-list/${$page?.props?.auth?.school?.state_lga_id}/${$page?.props?.auth?.school?.school_category}/${$page?.props?.auth?.school?.school_type_id}/${$page?.props?.auth?.school?.id}/${filters.session_term_id}`"
                target="_blank"
                class="btn btn-primary"
                rel="noopener noreferrer"
              >
                View WASSCE List
              </a>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-4 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session Term</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.session_term_id"
                      @change="
                        check();
                        getRegisteredStudents(filters);
                        getNonPaginatedRegisteredStudents(filters);
                        getAnalytics(filters);
                      "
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
                      <span class="input-group-text">Programme</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.programme_id"
                      @change="
                        getClasses(filters.programme_id);
                        getNonPaginatedRegisteredStudents(filters);
                        getRegisteredStudents(filters);
                        getAnalytics(filters);
                      "
                    >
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
                <div class="col-md-4 mb-2">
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
                      @change="
                        check();
                        getRegisteredStudents(filters);
                        getNonPaginatedRegisteredStudents(filters);
                        getClassId();
                        getAnalytics(filters);
                      "
                    >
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
                <div class="col-md-6 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Search</span>
                    </div>
                    <input
                      type="text"
                      v-model="filters.search"
                      @input="
                        getRegisteredStudents(filters);
                        getNonPaginatedRegisteredStudents(filters);
                        getAnalytics(filters);
                      "
                      id=""
                      class="form-control"
                    />
                  </div>
                </div>
              </div>
              <div class="">
                <div class="row">
                  <div class="col-md-6">
                    <div
                      class="alert alert-info float-left p-4"
                      v-if="
                        check_term[0].term.id == 3 &&
                        ($page.props.auth.school.school_category ==
                          'aprivate' ||
                          $page.props.auth.school.school_category ==
                            'uprivate') &&
                        filters.class_school_id
                      "
                    >
                      <div>
                        <span>
                          <i class="fa fa-info-circle mr-2"></i>
                          <strong>
                            All Student Checked will be promoted
                          </strong>
                        </span>
                        <br />
                        <span>
                          <i class="fa fa-info-circle mr-2"></i>
                          <strong>
                            To repeat a student kindly uncheck to select
                            students to repeat.
                          </strong>
                        </span>
                      </div>
                      <span
                        style="
                          font-size: 14px;
                          color: #343a40 !important;
                          font-weight: 700;
                        "
                      >
                        <i class="fa fa-info-circle mr-2"></i>
                        You have Selected
                        <span
                          class="font-weight-bold"
                          style="
                            font-size: 14px !important;
                            font-weight: 700;
                            color: #343a40 !important;
                          "
                          >{{ calculateSelected.length }}</span
                        >
                        Student out of
                        <span
                          class="font-weight-bold"
                          style="
                            font-size: 14px !important;
                            font-weight: 700;
                            color: #343a40 !important;
                          "
                          >{{ students.data.length }}</span
                        >
                        to be promoted</span
                      >
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div
                      class="alert alert-secondary float-left"
                      v-if="
                        check_term[0].term.id == 3 &&
                        ($page.props.auth.school.school_category ==
                          'aprivate' ||
                          $page.props.auth.school.school_category ==
                            'uprivate') &&
                        filters.class_school_id
                      "
                    >
                      <div
                        v-if="
                          students.data.filter(
                            (item) => item.promotion_recommendation === null
                          ).length > 0
                        "
                      >
                        <div class="row">
                          <div class="col-md-6 border-right mb-3 text-center">
                            <div>
                              <strong>Total Promote</strong>
                              <span
                                class="badge bg-alternate text-white font-weight-bold"
                                style="font-size: 14px !important"
                                >{{ calculateSelected.length }}</span
                              >
                            </div>
                          </div>
                          <div class="col-md-6 text-center">
                            <div>
                              <strong>Total Repeat</strong>
                              <span
                                class="badge bg-alternate text-white font-weight-bold"
                                style="font-size: 14px !important"
                                >{{ uncheckedStudents.length }}</span
                              >
                            </div>
                          </div>
                          <div class="col-md-2"></div>
                          <div
                            class="col-md-8 mt-1 mb-2 d-flex justify-content-center"
                          >
                            <button
                              class="btn btn-success btn-sm w-75"
                              @click="promote()"
                              v-if="
                                check_term[0].term.id == 3 &&
                                ($page.props.auth.school.school_category ==
                                  'aprivate' ||
                                  $page.props.auth.school.school_category ==
                                    'uprivate') &&
                                filters.class_school_id
                              "
                            >
                              Process Promotion
                              <!-- <span
                                class="badge bg-alternate font-weight-bold"
                                style="font-size: 14px !important"
                                >{{ calculateSelected.length }}</span
                              > -->
                            </button>
                          </div>
                          <div class="col-md-2"></div>
                        </div>
                      </div>
                      <div v-else>
                        <div class="row">
                          <div class="col-md-6 border-right mb-3 text-center">
                            <div>
                              <strong>Total Promoted</strong>

                              <span
                                class="badge bg-alternate text-white font-weight-bold"
                                style="font-size: 14px !important"
                                >{{
                                  students.data.filter(
                                    (item) =>
                                      item.promotion_recommendation ==
                                      "promoted"
                                  ).length
                                }}</span
                              >
                            </div>
                          </div>
                          <div class="col-md-6 text-center">
                            <div>
                              <strong>Total Repeated</strong>
                              <span
                                class="badge bg-alternate text-white font-weight-bold"
                                style="font-size: 14px !important"
                                >{{
                                  students.data.filter(
                                    (item) =>
                                      item.promotion_recommendation ==
                                      "not promoted"
                                  ).length
                                }}</span
                              >
                            </div>
                          </div>
                          <div class="col-md-2"></div>
                          <div
                            class="col-md-8 mt-1 mb-2 d-flex justify-content-center"
                          >
                            <button
                              class="btn btn-success btn-sm w-75"
                              @click="promote()"
                              v-if="
                                check_term[0].term.id == 3 &&
                                ($page.props.auth.school.school_category ==
                                  'aprivate' ||
                                  $page.props.auth.school.school_category ==
                                    'uprivate') &&
                                filters.class_school_id
                              "
                              :disabled="
                                students.data.filter(
                                  (item) =>
                                    item.promotion_recommendation == null
                                ).length
                              "
                            >
                              Process List
                              <!-- <span
                                class="badge bg-alternate font-weight-bold"
                                style="font-size: 14px !important"
                                >{{ calculateSelected.length }}</span
                              > -->
                            </button>
                          </div>
                          <div class="col-md-2"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <VueElementLoading
                  :active="loading"
                  spinner="line-scale"
                  color="var(--primary)"
                />
                <div
                  class="table-responsive mt-4 mb-2"
                  v-if="students.data.length"
                >
                  <table
                    class="table table-sm table-striped table-bordered table-hover"
                  >
                    <thead>
                      <tr>
                        <th width="3%">#</th>

                        <th width="40%">Basic Info</th>
                        <th width="40%">School</th>
                        <th
                          width="10%"
                          v-if="
                            check_term[0].term.id == 3 &&
                            ($page.props.auth.school.school_category ==
                              'aprivate' ||
                              $page.props.auth.school.school_category ==
                                'uprivate') &&
                            filters.class_school_id
                          "
                        >
                          <label
                            for="setting"
                            v-if="
                              students.data.filter(
                                (item) => item.promotion_recommendation === null
                              ).length > 0
                            "
                          >
                            <input
                              type="checkbox"
                              v-model="selectAll"
                              ref="rolesSelected"
                              @change="calcSelected"
                              id="setting"
                            />
                            Promotion List
                          </label>
                          <label v-else> Processed Status </label>
                        </th>
                        <th width="5%">Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="(stu, index) in students.data" :key="index">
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
                                  {{ stu.sex }}
                                </div>
                                <div class="widget-subheading">
                                  {{ stu.class_name }}-{{
                                    stu.class_desc_name
                                  }}
                                  ({{ stu.progname }})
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
                          <div class="widget-content p-0">
                            <div class="widget-content-wrapper">
                              <div class="widget-content-left mr-3">
                                <img
                                  width="42"
                                  height="50"
                                  :src="stu.school_logo"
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
                              </div>
                              <div class="widget-content-right">
                                <div class="badge badge-danger">
                                  {{ stu.school_code }}
                                </div>
                              </div>
                            </div>
                          </div>
                        </td>
                        <td
                          v-if="
                            check_term[0].term.id == 3 &&
                            ($page.props.auth.school.school_category ==
                              'aprivate' ||
                              $page.props.auth.school.school_category ==
                                'uprivate') &&
                            filters.class_school_id
                          "
                        >
                          <div v-if="stu.promotion_recommendation == null">
                            <div
                              v-if="
                                check_term[0].term.id == 3 &&
                                ($page.props.auth.school.school_category ==
                                  'aprivate' ||
                                  $page.props.auth.school.school_category ==
                                    'uprivate') &&
                                filters.class_school_id
                              "
                            >
                              <label :for="'check' + index">
                                <input
                                  type="checkbox"
                                  v-model="filters.promote_setting"
                                  :name="'check' + index"
                                  :value="stu.user_id"
                                  @change="calcSelected"
                                />

                                <span
                                  v-if="
                                    filters.promote_setting.includes(
                                      stu.user_id
                                    )
                                  "
                                  class="badge badge-success ml-2 font-weight-bold"
                                  >promote</span
                                >
                                <span
                                  v-else
                                  class="badge badge-danger ml-2 font-weight-bold"
                                  >repeat</span
                                >
                              </label>
                            </div>
                          </div>

                          <div v-else>
                            <div
                              v-if="
                                check_term[0].term.id == 3 &&
                                ($page.props.auth.school.school_category ==
                                  'aprivate' ||
                                  $page.props.auth.school.school_category ==
                                    'uprivate') &&
                                filters.class_school_id
                              "
                            >
                              <span
                                v-if="
                                  stu.promotion_recommendation == 'promoted'
                                "
                                class="badge badge-success ml-2 font-weight-bold"
                                >promoted</span
                              >
                              <span
                                v-if="
                                  stu.promotion_recommendation == 'not promoted'
                                "
                                class="badge badge-danger ml-2 font-weight-bold"
                                >repeated</span
                              >
                            </div>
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
                              <!-- <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="purgeStudent(stu.user_id)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Delete Student</span>
                                </button>
                              </div> -->
                              <div>
                                <a
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  :href="
                                    '/result/client/dossier/' + stu.user_id
                                  "
                                  target="_blank"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>View Result</span>
                                </a>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="registerSubject(stu.reg_id, filters)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Register Subject</span>
                                </button>
                              </div>
                              <div
                                v-if="
                                  userHasPermission(
                                    'core.structure.registration.change_class'
                                  )
                                "
                              >
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('change-class');
                                    getCurrent(stu.user_id);
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Change Class</span>
                                </button>
                              </div>

                              <div
                                v-if="
                                  userHasPermission(
                                    'core.structure.registration.remove_from_class'
                                  )
                                "
                              >
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="removeFromClass(stu.user_id)"
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Remove From Class</span>
                                </button>
                              </div>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show('change-class-arm');
                                    curr = stu;
                                  "
                                >
                                  <i class="dropdown-icon lnr-inbox"></i>
                                  <span>Change Class Arm</span>
                                </button>
                              </div>
                              <div></div>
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
    </transition>

    <!-- Print section-->
    <vue-easy-print tableShow ref="easyPrint" v-if="filters.class_school_id">
      <div class="reg-table" style="display: none">
        <div class="col-12">
          <div class="text-center mb-4">
            <img
              :src="$page.props.auth.school.school_logo"
              width="100"
              height="100"
              alt=""
            />
            <h4>{{ $page.props.auth.school.school_name }}</h4>
            <h5 class="'mt-5">
              School Class Register for {{ all_students[0].progname }} -
              {{ all_students[0].class_name }}
              {{ all_students[0].class_desc_name }}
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
                  <th>Students name</th>
                  <th>Students id</th>
                  <th>Gender</th>
                  <th>Class</th>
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
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </vue-easy-print>

    <!-- Add student to  class -->
    <b-modal
      id="add-to-class"
      size="lg"
      hide-footer
      title="Add Student to Class"
    >
      <AddToClass
        :my_modal="this.$bvModal"
        :school_id="school_id"
        :programmes="school_programmes"
        @students-added="getRegisteredStudents(filters)"
      />
    </b-modal>
    <!-- END Add student to  class -->
    <!-- Add student to  class -->
    <b-modal
      id="change-class"
      size="md"
      hide-footer
      title="Change Students Class"
    >
      <ChangeClass
        :my_modal="this.$bvModal"
        :school_id="school_id"
        :programmes="school_programmes"
        :user="edit_student"
        :sessTerm="filters.session_term_id"
        @students-class-changed="getRegisteredStudents(filters)"
      />
    </b-modal>
    <b-modal
      id="change-class-arm"
      size="md"
      hide-footer
      title="Change Class Arm"
    >
      <ChangeClassArm
        :my_modal="this.$bvModal"
        :current="curr"
        @students-class-arm-changed="getRegisteredStudents(filters)"
      />
    </b-modal>
    <!-- END Add student to  class -->
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/Layout/Components/Pagination";
import CreateStudent from "./Partials/CreateStudent";
import EditStudent from "./Partials/EditStudent";
import AddToClass from "./Partials/AddToClass";
import ChangeClass from "./Partials/ChangeClass";
import ChangeClassArm from "./Partials/ChangeClassArm";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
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
    AddToClass,
    ChangeClass,
    ChangeClassArm,
    vueEasyPrint,
  },
  props: ["migrate", "prev_ses_term"],
  data() {
    return {
      heading: "Students Manager",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      current_users: null,
      students: { data: [] },
      user_types: {},
      current: {},
      filters: {
        promote_setting: [],
        unchecked: [],
      },
      school_id: this.$page.props.auth.school.id,
      school_type: {},
      session_term: {},
      school_adm_cat: {},
      schools: {},
      lgas: {},
      edit_student: {},
      analyticsData: {},
      getClassesLoading: false,
      analyticsLoading: false,
      school_programmes: {},
      class_school: {},
      class_school_id: "",
      loading: false,
      all_students: [],
      curr: {},
      showStatus: false,
      selected: [],
      calculateSelected: [],
      repeater: [],
      check_term: {},
    };
  },

  methods: {
    calcSelected() {
      this.calculateSelected = this.filters.promote_setting;
    },

    check() {
      var term = this.session_term.filter(
        (term) => term.id === this.filters.session_term_id
      );

      this.check_term = term;

      if (
        term.length &&
        term[0].term_id == 3 &&
        (this.$page.props.auth.school.school_category == "aprivate" ||
          this.$page.props.auth.school.school_category == "uprivate")
      ) {
        this.showStatus = true;
      }
    },
    getClassId() {
      var term = this.class_school.filter(
        (c) => c.id === this.filters.class_school_id
      );
      term.forEach((element) => {
        this.filters.classId = element.class_id;
      });
    },
    promote() {
      this.$swal({
        icon: "warning",
        title: "Process list",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.filters.school_id = this.$page.props.auth.school.id;
          this.filters.unchecked = this.uncheckedStudents;
          this.loading = true;
          axios
            .post(
              route("core.structure.registration.promote_student"),
              this.filters
            )
            .then((res) => {
              this.loading = false;
              toastr["success"]("Action Successfull", "Success");
              this.getRegisteredStudents();
            })
            .catch((err) => {
              toastr["error"](err.response.data.message, "Error");
              this.loading = false;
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
    printReg() {
      this.$refs.easyPrint.print();
    },
    getRegisteredStudents(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("core.structure.registration.registered_student");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.loading = false;
          this.students = res.data.data;

          if (this.students.data && this.students.data.length > 0) {
            this.filters.promote_setting = this.students.data.map(
              (student) => student.user_id
            );
            this.calculateSelected = this.filters.promote_setting;
          }
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },
    getNonPaginatedRegisteredStudents(filters = null, url = false) {
      this.loading = true;
      let uri = url
        ? url
        : this.route("core.structure.registration.registered_student");
      axios
        .post(uri, { filters: filters, not_paginated: true })
        .then((res) => {
          this.loading = false;
          this.all_students = res.data.data;
        })
        .catch((err) => {
          this.loading = false;
        })
        .finally(() => {
          this.loading = false;
        });
    },

    getCurrent(data) {
      this.edit_student = data;
    },

    getSchoolProgrammes() {
      let url = this.route("api.school_programme", {
        school_id: this.school_id,
      });
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
      });
    },
    getAnalytics(filters = null, url = false) {
      this.analyticsLoading = true;

      axios({
        method: "post",
        url: this.route("core.structure.registration.getAnalytics"),
        data: { filters: filters },
      })
        .then((res) => {
          this.analyticsData = res.data.data;
          this.analyticsLoading = false;
        })
        .catch((err) => {
          this.analyticsLoading = false;
          toastr.error("cannot delete this course registration", "error");
        })
        .finally(() => {
          this.analyticsLoading = false;
        });
    },
    migrateStudent() {
      this.loading = true;
      let payload = {
        school_id: this.$page.props.auth.school.id,
        prev_ses_term: this.prev_ses_term,
      };
      axios
        .post(
          this.route("core.structure.registration.migrate_students"),
          payload
        )
        .then(() => {
          toastr.success("Operation Successful", "success");

          this.getRegisteredStudents(this.filters);
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
          this.$swal("Error", err.response.data.message, "error");
        });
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
    removeFromClass(user_id) {
      this.$swal({
        icon: "warning",
        title: "Remove Student From Class",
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
            url: this.route("core.users.students.remove_from_class"),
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

    getClasses(id) {
      this.getClassesLoading = true;
      let url = this.route("api.get_school_classes", { programme_id: id });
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
    removeFromClass(user_id) {
      this.$swal({
        icon: "warning",
        title: "Remove Student From Class",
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
            url: this.route("core.users.students.remove_from_class"),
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

    getSchoolClass() {
      let url = this.route("api.get_my_lga");
      axios.get(url).then((res) => {
        this.lgas = res.data;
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
        this.check();
      });
    },

    removeClass(user_id, filters = null) {
      filters.user_id = user_id;
      filters.school_id = this.school_id;
      this.$swal({
        icon: "warning",
        title: "Remove From Class",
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
          var url = this.route("core.structure.registration.remove_student");
          axios
            .post(url, { filters: filters })
            .then((res) => {
              this.getRegisteredStudents(filters);
              this.loading = false;
            })
            .catch((err) => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },

    registerSubject(reg_id, filters = null) {
      filters.reg_id = reg_id;
      this.$swal({
        icon: "warning",
        title: "Register all Subjects",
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
          var url = this.route("core.structure.registration.register_subject");
          axios
            .post(url, { filters: filters })
            .then((res) => {
              this.getRegisteredStudents(filters);
              this.loading = false;
            })
            .catch((err) => {
              this.loading = false;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getRegisteredStudents(this.filters, k);
    },
    removeFromClass(user_id) {
      this.$swal({
        icon: "warning",
        title: "Remove Student From Class",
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
            url: this.route("core.users.students.remove_from_class"),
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
  },
  computed: {
    selectAll: {
      get() {
        return this.students.data && this.students.data.length > 0
          ? this.filters.promote_setting.length === this.students.data.length
          : false;
      },
      set(value) {
        if (value) {
          this.filters.promote_setting = this.students.data.map(
            (student) => student.user_id
          );
        } else {
          this.filters.promote_setting = [];
        }
      },
    },
    uncheckedStudents() {
      // Return an array of unchecked student user IDs
      return this.students.data
        .filter(
          (student) => !this.filters.promote_setting.includes(student.user_id)
        )
        .map((student) => student.user_id);
    },
  },
  // computed: {
  //   selectAll: {
  //     get() {
  //       return (
  //         this.students.data.length > 0 &&
  //         this.students.data.every((student) =>
  //           this.filters.promote_setting.includes(student.user_id)
  //         )
  //       );
  //     },
  //     set(value) {
  //       if (value) {
  //         // Add all students on the current page to promote_setting
  //         this.students.data.forEach((student) => {
  //           if (!this.filters.promote_setting.includes(student.user_id)) {
  //             this.filters.promote_setting.push(student.user_id);
  //           }
  //         });
  //       } else {
  //         // Remove all students on the current page from promote_setting
  //         this.students.data.forEach((student) => {
  //           const index = this.filters.promote_setting.indexOf(student.user_id);
  //           if (index > -1) {
  //             this.filters.promote_setting.splice(index, 1);
  //           }
  //         });
  //       }
  //     },
  //   },
  // },

  mounted() {
    this.getNonPaginatedRegisteredStudents(this.filters);
    this.getSchoolProgrammes();
    this.getRegisteredStudents(this.filters);
    this.getSessionTerm();
    this.getAnalytics(this.filters);
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style>
@media Print {
  .reg-table {
    display: block !important;
  }
}
</style>
