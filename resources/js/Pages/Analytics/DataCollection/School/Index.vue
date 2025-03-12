<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <!-- <div class="card mb-3">
            <div class="card-body">
 
              <div class="row mb-3 mt-3 p-4">
                <div class="card col-md-6 col-sm-12 col-12 mb-2" style="height:125px;">
                  <div class="input-group mt-5 pb-4" >
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session Term</span>
                    </div>
                    <select class="form-control custom-select" v-model="filters.session_term_id" 
                    @change="
                    getClassDistribution(filters.session_term_id);
                    getChatData(filters.session_term_id); 
                    getClassPerformance(filters.classes_id);
                    getTeacherWithPerformance(filters.classes_id);
                    setClassId(SchoolDetails.school_type_id)
                    ">
                      <option value="">-- choose type --</option>
                      <option v-for="ses_term in session_term" :key="ses_term.id" :value="ses_term.id">{{ses_term.session_name + ' - ' +
                      ses_term.term_name}}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6" >
                    <SearchUser  :user_data="user_data"/>
                </div>
              </div>
            </div>
            
          </div> -->
          <div class="row mb-5">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
                  <VueElementLoading
                    :active="loading2"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div class="row pr-2 pl-2">
                    <div class="col-md-6 space_up">
                      <div class="input-group pb-4">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Session Term</span>
                        </div>
                        <select
                          class="form-control custom-select"
                          v-model="filters.session_term_id"
                          @change="
                            getClassDistribution(filters.session_term_id);
                            getChatData(filters.session_term_id);
                            getClassPerformance(filters.classes_id);
                            getTeacherWithPerformance(filters.classes_id);
                            setClassId(SchoolDetails.school_type_id);
                            getFilteredSessionTerm(filters.session_term_id);
                          "
                        >
                          <option value="">-- choose type --</option>
                          <option
                            v-for="ses_term in session_term"
                            :key="ses_term.id"
                            :value="ses_term.id"
                          >
                            {{
                              ses_term.session_name + " - " + ses_term.term_name
                            }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <SearchUser :user_data="user_data" />
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6 col-12 img-fluid">
                      <div class="row">
                        <div class="col-md-3 mobile_screen">
                          <img
                            width="70px"
                            height="100px"
                            class="pt-3"
                            :src="SchoolDetails.school_logo"
                            alt=""
                          />
                        </div>
                        <div class="col-md-9 col-12">
                          <h5 class="font-weight-bold">
                            {{
                              SchoolDetails.school_name
                                ? SchoolDetails.school_name
                                : "-"
                            }}<br />
                            <br />
                            {{
                              SchoolDetails.lga && SchoolDetails.lga.lganame
                                ? SchoolDetails.lga.lganame
                                : "-"
                            }}
                          </h5>
                          <br />
                          <p class="text-capitalize">
                            {{ SchoolDetails.school_category }} ({{
                              SchoolDetails.school_type &&
                              SchoolDetails.school_type.type
                                ? SchoolDetails.school_type.type
                                : "-"
                            }})
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6 col-12">
                      <div class="row">
                        <div class="col-md-7">
                          <h5 class="font-weight-bold">
                            {{
                              SchoolDetails.school_type &&
                              SchoolDetails.school_type.type &&
                              SchoolDetails.school_type.id === 1
                                ? "HEAD TEACHER"
                                : "PRINCIPAL"
                            }}
                          </h5>
                        </div>
                        <div class="col-md-5"></div>
                      </div>
                      <div class="row">
                        <div
                          class="col-md-7 appointment-wrapper mb-3"
                          v-if="appointment != null"
                        >
                          <p class="m-0">
                            <span class="font-weight-bold">Name:</span
                            ><a href="#"
                              ><span
                                class="font-weight-bold mb-4"
                                @click="visitProfile(appointment.user)"
                              >
                                {{
                                  appointment.user && appointment.user.fname
                                    ? appointment.user.fname
                                    : "-"
                                }}&nbsp;&nbsp;
                                {{
                                  appointment.user && appointment.user.lname
                                    ? appointment.user.lname
                                    : "-"
                                }}</span
                              ></a
                            >
                          </p>
                          <p class="m-0">
                            <span class="font-weight-bold">Phone No:</span>
                            {{
                              appointment.user && appointment.user.phone
                                ? appointment.user.phone
                                : "-"
                            }}
                          </p>
                          <p class="m-0">
                            <span class="font-weight-bold">Email Address:</span>
                            {{
                              appointment.user && appointment.user.email
                                ? appointment.user.email
                                : "-"
                            }}
                          </p>
                        </div>
                        <div class="col-md-7 text-center" v-else>
                          <div
                            class="col-md-12 col-12 badge badge-dark text-center p-3"
                          >
                            {{
                              SchoolDetails.school_type &&
                              SchoolDetails.school_type.type &&
                              SchoolDetails.school_type.id === 1
                                ? "Head Teacher Not Appointed."
                                : "Principal Not Appointed."
                            }}
                          </div>
                        </div>
                        <div class="col-md-5 text-center">
                          <p class="badge badge-danger font-weight-bold">
                            {{ SchoolDetails.school_code }}
                          </p>
                          <br />
                          <a
                            :href="'/location/' + user_data"
                            target="_blank"
                            title="School's Geographical Location"
                          >
                            <i class="vsm-icon fa fa-map-marker fa-2x ml-3"></i>
                          </a>
                        </div>
                      </div>

                      <!-- school head -->
                      <div
                        class="row"
                        v-if="SchoolDetails.school_category == 'private'"
                      >
                        <div class="col-md-7">
                          <h5 class="font-weight-bold">SCHOOL OWNER</h5>
                        </div>
                        <div class="col-md-5"></div>
                      </div>
                      <div
                        class="row"
                        v-if="SchoolDetails.school_category == 'private'"
                      >
                        <div
                          class="col-md-7 appointment-wrapper mb-3"
                          v-if="school_owner != null"
                        >
                          <p class="m-0">
                            <span class="font-weight-bold">Name:</span
                            ><a href="#"
                              ><span
                                class="font-weight-bold mb-4"
                                @click="visitProfile(school_owner.user)"
                              >
                                {{
                                  school_owner.user && school_owner.user.fname
                                    ? school_owner.user.fname
                                    : "-"
                                }}&nbsp;&nbsp;
                                {{
                                  school_owner.user && school_owner.user.lname
                                    ? school_owner.user.lname
                                    : "-"
                                }}</span
                              ></a
                            >
                          </p>
                          <p class="m-0">
                            <span class="font-weight-bold">Phone No:</span>
                            {{
                              school_owner.user && school_owner.user.phone
                                ? school_owner.user.phone
                                : "-"
                            }}
                          </p>
                          <p class="m-0">
                            <span class="font-weight-bold">Email Address:</span>
                            {{
                              school_owner.user && school_owner.user.email
                                ? school_owner.user.email
                                : "-"
                            }}
                          </p>
                        </div>
                        <div class="col-md-7 text-center" v-else>
                          <div
                            class="col-md-12 col-12 badge badge-dark text-center p-3"
                          >
                            School Owner Not Set
                          </div>
                        </div>
                      </div>
                      <!-- end -->
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="card">
                <div class="card-body">
                  <div class="card-header mb-3">
                    <h5 class="card-title">Learners Distribution</h5>
                  </div>
                  <div
                    class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0"
                  >
                    <VueElementLoading
                      :active="loading1"
                      spinner="line-scale"
                      color="var(--primary)"
                    />

                    <BarChat
                      v-if="!loading1"
                      :chartdata="chartdata"
                      :options="chatoptions"
                      :key="chatComponentKey"
                    />
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="row">
                <div class="col-md-12 mb-4">
                  <div class="card">
                    <div class="card-body">
                      <VueElementLoading
                        :active="loading2"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <div class="table">
                        <div class="row">
                          <div class="col-md-6">
                            <h5 class="text-center font-weight-bold">
                              Teacher - Student Ratio
                            </h5>
                            <br />
                            <h3 class="text-center">
                              {{ student_teacher_ratio }}
                            </h3>
                          </div>
                          <div class="col-md-6">
                            <h5 class="text-center font-weight-bold">
                              Classroom Student Ratio
                            </h5>
                            <br />
                            <h3 class="text-center">
                              {{ class_student_ratio }}
                            </h3>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-12" v-if="SchoolDetails.school_type_id != 3">
                  <div class="card">
                    <div class="card-body">
                      <VueElementLoading
                        :active="loading2"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <div class="table table-responsive">
                        <table
                          class="table table-striped table-bordered table-hover"
                        >
                          <thead>
                            <tr class="text-center">
                              <th scope="col">Cut-Off</th>
                              <th scope="col">Quota</th>
                              <th scope="col">Placed</th>
                            </tr>
                          </thead>
                          <tbody
                            class="text-center"
                            v-if="SchoolDetails.is_model == 'no'"
                          >
                            <tr>
                              <th scope="row">-</th>
                              <td class="text-primary">{{ schoolQuota }}</td>
                              <td
                                class="text-info"
                                style="cursor: pointer"
                                @click="$bvModal.show('show_placed_quota')"
                              >
                                {{ quota_used }}
                              </td>
                            </tr>
                          </tbody>
                          <tbody class="text-center" v-else>
                            <tr>
                              <th scope="row">{{ cut_off }}</th>
                              <td class="text-primary">{{ schoolQuota }}</td>
                              <td
                                class="text-info"
                                style="cursor: pointer"
                                @click="$bvModal.show('show_placed_quota')"
                              >
                                {{ quota_used }}
                              </td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>

                <div class="col-md-12">
                  <div class="card">
                    <div class="card-body">
                      <VueElementLoading
                        :active="loading2"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <div class="table table-responsive">
                        <table
                          class="table table-striped table-bordered table-hover"
                        >
                          <thead>
                            <tr class="text-center">
                              <th scope="col">Class</th>
                              <th scope="col">Total</th>
                              <th scope="col">Av. Age</th>
                            </tr>
                          </thead>
                          <tbody class="text-center">
                            <tr
                              v-for="(data, index) in distr_per_class"
                              :key="index"
                            >
                              <td scope="row">{{ data.name }}</td>
                              <td class="text-primary">
                                <div
                                  class="action_div text-capitalize actions-icon-btn"
                                >
                                  <b-dropdown
                                    toggle-class="btn-icon btn-icon-only"
                                    variant="link"
                                    right
                                  >
                                    <span slot="button-content">
                                      <a href="#">
                                        {{
                                          data.total
                                            ? data.total.toLocaleString()
                                            : "-"
                                        }}
                                      </a>
                                      <!-- <a href="#" @click="$bvModal.show('show_total'); setCurrent(data);"> &nbsp;&nbsp;<i class="fa fa-download" aria-hidden="true"></i>
                                        </a> -->
                                    </span>
                                    <div>
                                      <button
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"
                                        @click="
                                          $bvModal.show('show_class_list');
                                          setClassCurrent(data);
                                        "
                                      >
                                        <span> View Breakdown</span>
                                      </button>
                                      <button
                                        type="button"
                                        tabindex="1"
                                        class="dropdown-item"
                                        @click="
                                          $bvModal.show('show_total');
                                          setCurrent(data);
                                        "
                                      >
                                        <span> Download as excel </span>
                                      </button>
                                    </div>
                                  </b-dropdown>
                                </div>
                              </td>
                              <td class="text-info">
                                {{
                                  data.av_age
                                    ? data.av_age.toLocaleString()
                                    : "-"
                                }}
                              </td>
                            </tr>
                            <tr>
                              <th>Total</th>
                              <th>{{ total }}</th>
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

          <div class="row mb-3 mt-3">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
                  <VueElementLoading
                    :active="loading2"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div class="row p-4">
                    <div class="col-md-6">
                      <div class="row">
                        <div class="col-md-6">
                          <h5>
                            <span class="font-weight-bold">Teaching</span> :<a
                              href="#"
                              @click="$bvModal.show('show_teaching_total')"
                              >{{ addedTeachersCount }}
                            </a>
                          </h5>
                          <br />
                          <h5>
                            <span class="font-weight-bold">Male</span> :<a
                              href="#"
                              @click="$bvModal.show('show_male_teaching_staff')"
                              >{{
                                TeachersTypeCount && TeachersTypeCount[0].MALE
                              }}
                            </a>
                          </h5>
                          <br />
                          <h5>
                            <span class="font-weight-bold">Female</span> :<a
                              href="#"
                              @click="
                                $bvModal.show('show_female_teaching_staff')
                              "
                              >{{
                                TeachersTypeCount && TeachersTypeCount[0].FEMALE
                              }}</a
                            >
                          </h5>
                        </div>

                        <div class="col-md-6">
                          <h5>
                            <span class="font-weight-bold">Non-Teaching</span
                            >:<a
                              href="#"
                              @click="$bvModal.show('show_non_teaching_total')"
                            >
                              {{ addedNonTeachersCount }}
                            </a>
                          </h5>
                          <br />
                          <h5>
                            <span class="font-weight-bold">Male</span>:<a
                              href="#"
                              @click="
                                $bvModal.show('show_non_male_teaching_staff')
                              "
                            >
                              {{
                                NonTeachersTypeCount &&
                                NonTeachersTypeCount[0].MALE
                              }}
                            </a>
                          </h5>
                          <br />
                          <h5>
                            <span class="font-weight-bold">Female</span>:<a
                              href="#"
                              @click="
                                $bvModal.show('show_non_female_teaching_staff')
                              "
                            >
                              {{
                                NonTeachersTypeCount &&
                                NonTeachersTypeCount[0].FEMALE
                              }}
                            </a>
                          </h5>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row">
                        <div class="col-md-12 text-center">
                          <h5 class="font-weight-bold">Qualifications</h5>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-12">
                          <div class="table table-responsive">
                            <table
                              class="table table-striped table-bordered table-hover"
                            >
                              <thead>
                                <tr class="text-center">
                                  <th scope="col">Below SSCE</th>
                                  <th scope="col">SSCE/WASSCE</th>
                                  <th scope="col">Grade II</th>
                                  <th scope="col">OND / Diploma</th>
                                  <th scope="col">NCE</th>
                                  <th scope="col">HND</th>
                                  <th scope="col">B.Sc.</th>
                                  <th scope="col">B.A</th>
                                  <th scope="col">
                                    B.Sc. WITH TEACHING QUALIFICATION
                                  </th>
                                  <th scope="col">
                                    B.A WITH TEACHING QUALIFICATION
                                  </th>
                                  <th scope="col">B.TECH / B.SC ENGINEERING</th>
                                  <th scope="col">B.ED/B.SC(Ed)</th>
                                  <th scope="col">M.SC</th>
                                  <th scope="col">M.A</th>
                                  <th scope="col">
                                    M.SC WITH TEACHING QUALIFICATION
                                  </th>
                                  <th scope="col">
                                    M.A WITH TEACHING QUALIFICATION
                                  </th>
                                  <th scope="col">M.ED</th>
                                  <th scope="col">
                                    P.HD WITH TEACHING QUALIFICATION
                                  </th>
                                  <th scope="col">
                                    P.HD WITHOUT TEACHING QUALIFICATION
                                  </th>
                                  <th scope="col">
                                    HND with Teaching Qualification
                                  </th>
                                  <th scope="col">
                                    B.Sc WITH PGDE OR NCS BACKGROUND
                                  </th>
                                  <th scope="col">B.Ed/B.Sc (Ed) (S.T.E.M)</th>
                                  <th scope="col">
                                    B.Ed/B.Sc (Ed) without (S.T.E.M)
                                  </th>
                                </tr>
                              </thead>
                              <tbody class="text-center">
                                <tr>
                                  <td
                                    v-for="(data, index) in QualificationCount"
                                    :key="index"
                                  >
                                    <a
                                      href="#"
                                      @click="
                                        $bvModal.show(
                                          'show_teacher_qualification'
                                        );
                                        Qualification_id = data;
                                      "
                                      >{{ data.count }}</a
                                    >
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
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="mb-3 card">
                <div class="card-header-tab card-header">
                  <div
                    class="card-header-title font-size-lg text-capitalize font-weight-normal"
                    style="position: relative !important"
                  >
                    <i
                      class="header-icon lnr-dice mr-3 text-muted opacity-6"
                    ></i>
                    Analytical Report
                  </div>
                </div>
                <div class="card-body">
                  <div class="row mb-3">
                    <div class="col-md-6 mb-1">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Class</span>
                        </div>
                        <select
                          class="form-control custom-select"
                          v-model="filters.classes_id"
                          @change="
                            getClassTeacher(filters.classes_id),
                              getClassPerformance(filters.classes_id);
                            getTeacherWithPerformance(filters.classes_id);
                          "
                        >
                          <option value="">--select--</option>
                          <option
                            v-for="item in classes"
                            :key="item.classes_id"
                            :value="item.classes_id"
                          >
                            <!-- {{ item.name }} {{ item.dept_name ? item.dept_name:''}} -->
                            {{ item.class_name }}
                          </option>
                        </select>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <span style="font-size: 20px">Class Teacher :</span>
                      <a
                        href="#"
                        @click="visitProfile(classTeacher)"
                        style="font-size: 20px"
                        >{{ classTeacher.fullname }}</a
                      >
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- <div class="row"> -->

            <div class="col-md-6">
              <div class="card">
                <div class="card-body">
                  <div class="card-header mb-3">
                    <h5 class="card-title">Class Performance Analysis</h5>
                  </div>
                  <div
                    class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0"
                  >
                    <VueElementLoading
                      :active="loading1"
                      spinner="line-scale"
                      color="var(--primary)"
                    />

                    <BarChat
                      v-if="!loading1"
                      :chartdata="classChartData"
                      :options="chatoptions"
                      :key="chatComponentKey1"
                    />
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card">
                <div class="card-body">
                  <VueElementLoading
                    :active="loading2"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <div class="table table-responsive">
                    <table
                      class="table table-striped table-bordered table-hover"
                    >
                      <thead>
                        <tr>
                          <th scope="col">Subject</th>
                          <th scope="col">Teacher</th>
                          <th scope="col">%Pass Rate</th>
                          <th scope="col">%Fail Rate</th>
                          <th scope="col">Class Scoresheet</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr
                          v-for="(data, index) in subjectTeacherWithPer"
                          :key="index"
                        >
                          <!-- <td>{{data}}</td> -->
                          <td scope="row">{{ data.subject_name }}</td>
                          <td>
                            {{
                              data.lname + " " + data.fname + " " + data.mname
                            }}
                          </td>
                          <td>{{ data.perc_pass_count }}</td>
                          <td>{{ data.perc_fail_count }}</td>
                          <td>
                            <button type="button">
                              <a
                                :href="
                                  '/result/admin/uploads/scoresheet/view/' +
                                  data.alloc_id
                                "
                                style="width: 100% !important"
                              >
                                <i
                                  class="vsm-Íicon fa fa-file-text-o fa-2x ml-4 mt-2"
                                ></i>
                              </a>
                            </button>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
            <!-- </div> -->
          </div>
        </div>
      </div>
    </transition>

    <b-modal id="school-breakdown" size="lg" hide-footer>
      <template v-slot:modal-title>
        <b class="text-capitalize">{{ currentData.type }}</b> Learners breakdown
        by school for <b>{{ currentData.classDetails.name }}</b> class in
        <b>{{ currentData.data.lg_name }}</b> L.G.A
      </template>
      <!-- <SchoolBreakDown :my_modal="this.$bvModal" :currentData="currentData" /> -->
    </b-modal>

    <b-modal id="show_class_list" hide-footer :title="'Class Student\'s List'">
      <classList
        :my_modal="this.$bvModal"
        :currentClass="currentClass"
        :user_data="user_data"
      />
    </b-modal>

    <b-modal id="show_total" hide-footer :title="'Class List Download'">
      <classTotal
        :my_modal="this.$bvModal"
        :currentClass="currentClass"
        :user_data="user_data"
      />
    </b-modal>

    <b-modal
      size="lg"
      id="show_placed_quota"
      hide-footer
      :title="'List Of Placed Quota'"
    >
      <placedQuota
        :my_modal="this.$bvModal"
        :user_data="user_data"
        :filteredSessionTerm="filteredSessionTerm"
      />
    </b-modal>

    <b-modal
      size="lg"
      id="show_teaching_total"
      hide-footer
      :title="'Total Teaching Staff\'s List'"
    >
      <TeachingStaffTotal
        :my_modal="this.$bvModal"
        :TeachingStaffCount="viewTeaching"
        :user_data="user_data"
      />
    </b-modal>

    <b-modal
      size="lg"
      id="show_male_teaching_staff"
      hide-footer
      :title="'Male Teaching Staff\'s List'"
    >
      <TeachingStaffMale
        :my_modal="this.$bvModal"
        :TeachingStaffCount="viewTeaching"
        :user_data="user_data"
      />
    </b-modal>

    <b-modal
      size="lg"
      id="show_female_teaching_staff"
      hide-footer
      :title="'Female Teaching Staff\'s List'"
    >
      <TeachingStaffFemale
        :my_modal="this.$bvModal"
        :TeachingStaffCount="viewTeaching"
        :user_data="user_data"
      />
    </b-modal>

    <b-modal
      size="lg"
      id="show_non_teaching_total"
      hide-footer
      :title="'Total Teaching Staff\'s List'"
    >
      <NonTeachingStaffTotal
        :my_modal="this.$bvModal"
        :NonTeachingStaffCount="viewNonTeaching"
        :user_data="user_data"
      />
    </b-modal>

    <b-modal
      size="lg"
      id="show_non_male_teaching_staff"
      hide-footer
      :title="'Male Non Teaching Staff\'s List'"
    >
      <NonTeachingStaffMale
        :my_modal="this.$bvModal"
        :NonTeachingStaffCount="viewNonTeaching"
        :user_data="user_data"
      />
    </b-modal>

    <b-modal
      size="lg"
      id="show_non_female_teaching_staff"
      hide-footer
      :title="'Female Non Teaching Staff\'s List'"
    >
      <NonTeachingStaffFemale
        :my_modal="this.$bvModal"
        :NonTeachingStaffCount="viewNonTeaching"
        :user_data="user_data"
      />
    </b-modal>

    <b-modal
      size="lg"
      id="show_teacher_qualification"
      hide-footer
      :title="'Teacher\'s Qualification List'"
    >
      <teacherQualification
        :my_modal="this.$bvModal"
        :Qualification_id="Qualification_id"
        :user_data="user_data"
      />
    </b-modal>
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
import BarChat from "../../../Charts/chart";
import { ToggleButton } from "vue-js-toggle-button";
import classTotal from "./Partials/classTotal";
import classList from "./Partials/classList";
import SearchUser from "./Partials/SearchUser.vue";
import TeachingStaffTotal from "./Partials/TeachingStaffTotal";
import placedQuota from "./Partials/placedQuota";
import NonTeachingStaffTotal from "./Partials/NonTeachingStaffTotal";
import TeachingStaffMale from "./Partials/TeachingStaffMale";
import NonTeachingStaffMale from "./Partials/NonTeachingStaffMale";
import TeachingStaffFemale from "./Partials/TeachingStaffFemale";
import NonTeachingStaffFemale from "./Partials/NonTeachingStaffFemale";
import teacherQualification from "./Partials/teacherQualification";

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
  props: ["user_data"],

  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    "v-select": vSelect,
    VueElementLoading,
    vueEasyPrint,
    BarChat,
    ToggleButton,
    classTotal,
    classList,
    SearchUser,
    TeachingStaffTotal,
    placedQuota,
    TeachingStaffMale,
    TeachingStaffFemale,
    NonTeachingStaffTotal,
    NonTeachingStaffMale,
    NonTeachingStaffFemale,
    teacherQualification,
  },
  data() {
    return {
      session_term: {},
      sesTermAll: {},
      student_analytics: [],
      heading: "School General Report",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      registrations: { data: [] },
      user_types: {},
      school_type: {},
      schType: {},
      schools: [],
      filters: {
        class_id: "",
        session_term_id: "",
      },
      loading1: false,
      loading2: false,
      loading3: false,
      sts: false,
      getClassesLoading: false,
      lgas: "",
      counts: {},
      school_programmes: {},
      chatComponentKey: 0,
      chatComponentKey1: 0,
      school_type: {},
      school_type_id: "",
      school_category: "",
      distr_per_class: {},
      distr_per_lga: {},
      currentData: {},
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
            label: "",
            backgroundColor: "RGBA(37,0,191,0.32)",
            borderColor: "RGBA(37,0,191,1)",
            borderWidth: 1,
            hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            hoverBorderColor: "RGBA(0,255,0,0.99)",
            borderCapStyle: "round",
            data: [0, 0, 0, 0, 0, 0, 0, 0, 0],
          },
          {
            label: "",
            backgroundColor: "RGBA(0,254,0,0.32)",
            borderColor: "RGBA(0,254,0,1)",
            borderWidth: 1,
            hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            hoverBorderColor: "RGBA(0,255,0,0.99)",
            borderCapStyle: "round",
            data: [0, 0, 0, 0, 0, 0, 0, 0, 0],
          },
          // {
          //     label: "",
          //     backgroundColor: "RGBA(55, 18, 66, 0.76)",
          //     borderColor: "RGBA(220, 66, 150, 0.76)",
          //     borderWidth: 1,
          //     hoverBackgroundColor: "RGBA(112, 58, 157, 0.76)",
          //     hoverBorderColor: "RGBA(142, 247, 27, 0.59)",
          //     borderCapStyle: "round",
          //     data: [0, 0, 0, 0, 0, 0,0, 0, 0],
          // },
        ],
      },

      classChartData: {
        labels: [],
        datasets: [
          {
            label: "",
            backgroundColor: "RGBA(37,0,191,0.32)",
            borderColor: "RGBA(37,0,191,1)",
            borderWidth: 1,
            hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            hoverBorderColor: "RGBA(0,255,0,0.99)",
            borderCapStyle: "round",
            data: [0, 0, 0, 0, 0, 0, 0, 0, 0],
          },
          {
            label: "",
            backgroundColor: "RGBA(0,254,0,0.32)",
            borderColor: "RGBA(0,254,0,1)",
            borderWidth: 1,
            hoverBackgroundColor: "RGBA(225,0,0,0.23)",
            hoverBorderColor: "RGBA(0,255,0,0.99)",
            borderCapStyle: "round",
            data: [0, 0, 0, 0, 0, 0, 0, 0, 0],
          },
          // {
          //     label: "",
          //     backgroundColor: "RGBA(55, 18, 66, 0.76)",
          //     borderColor: "RGBA(220, 66, 150, 0.76)",
          //     borderWidth: 1,
          //     hoverBackgroundColor: "RGBA(112, 58, 157, 0.76)",
          //     hoverBorderColor: "RGBA(142, 247, 27, 0.59)",
          //     borderCapStyle: "round",
          //     data: [0, 0, 0, 0, 0, 0,0, 0, 0],
          // },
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
      total: 0,
      total_teaching: 0,
      appointment: {},
      SchoolDetails: {},
      addedTeachersCount: "",
      TeachersTypeCount: "",
      viewTeaching: "",
      viewNonTeaching: "",
      addedNonTeachersCount: "",
      NonTeachersTypeCount: "",
      QualificationCount: "",
      classes: {},
      classTeacher: "",
      student_teacher_ratio: "",
      class_student_ratio: "",
      schoolQuota: "",
      quota_used: "",
      cut_off: "",
      subjectTeacherWithPer: {},
      classPerformance: {},
      currentClass: [],
      Qualification_id: {},
      filteredSessionTerm: "",
      total_applicants: "",
      school_owner: {},
    };
  },
  methods: {
    getFilteredSessionTerm(sess_id) {
      this.filteredSessionTerm = sess_id;
    },

    setCurrent(data) {
      this.currentClass = data;
    },

    visitProfile(data) {
      this.loading = true;
      this.$inertia.visit("/profile/" + data.id);
    },

    setClassCurrent(data) {
      this.currentClass = data;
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
    getSchoolType() {
      var url = this.route("core.structure.school.type");
      axios
        .get(url)
        .then((res) => {
          this.school_type = res.data.data;
        })
        .catch((err) => {});
    },
    getSchoolClasses() {
      //get_sch_classes
      this.loading = true;
      // axios.get(this.route("datacollection.admin.school.get_sch_classes", {school_id : this.user_data}))
      axios
        .get("/result/admin/uploads/classesonly/fetch/" + this.user_data)
        .then((res) => {
          this.classes = res.data;
        })
        .catch((err) => {
          this.loading = false;
          toastr.error("Unable to Get School Class");
        })
        .finally(() => {
          this.loading = false;
        });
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
    getChatData(school_type_id = null, school_category = null, user_data) {
      // this.filters.session_term_id = this.$page.props.active_session.id
      // console.log()
      this.loading1 = true;
      axios
        .get(
          route("datacollection.admin.school.get_sch_analytics", {
            school_id: this.user_data,
            sess_term_id: this.filters.session_term_id,
          })
        )
        .then((res) => {
          console.log(res, 111);
          this.chartdata.labels = res.data.data.CLASS;
          this.chartdata.datasets[1].label = "MALE";
          this.chartdata.datasets[1].data = res.data.data.MALE;
          this.chartdata.datasets[0].label = "FEMALE";
          this.chartdata.datasets[0].data = res.data.data.FEMALE;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading1 = false;
          this.chatComponentKey += 1;
        });
    },
    getClassDistribution(sess_term) {
      this.loading2 = true;
      // alert('working')
      // console.log(sess_term,'kjhgfd');
      axios
        .get(
          route(
            "datacollection.admin.school.studentClassSchAnalytics",
            { school_id: this.user_data, sess_term_id: sess_term },
            {
              // school_type_id : this.school_type_id,
              // school_category:this.filters.school_category,
              session: this.filters.session_term_id,
            }
          )
        )
        .then((res) => {
          this.distr_per_class = res.data.data;
          console.log(this.distr_per_class, 3222);
          this.total = this.distr_per_class
            .map((el) => el.total)
            .reduce((ac, val) => {
              return val + ac;
            }, 0);
        })
        .catch((err) => {})
        .finally(() => {
          this.loading2 = false;
        });
    },

    getSchoolDetails(user_data) {
      this.loading3 = true;
      axios
        .get(
          route("datacollection.admin.school.getSchoolDetails", {
            school_id: user_data,
          })
        )
        .then((res) => {
          this.SchoolDetails = res.data.data;
          this.setClassId(this.SchoolDetails.school_type_id);
        })
        .catch((err) => {})
        .finally(() => {
          this.loading3 = false;
        });
    },
    getAppointment(user_data) {
      this.loading3 = true;
      axios
        .get(
          route("datacollection.admin.school.getAppointment", {
            school_id: user_data,
          })
        )
        .then((res) => {
          this.appointment = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading3 = false;
        });
    },
    getSchoolOwner(user_data) {
      this.loading3 = true;
      axios
        .get(
          route("datacollection.admin.school.getSchoolOwner", {
            school_id: user_data,
          })
        )
        .then((res) => {
          this.school_owner = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading3 = false;
        });
    },

    getTeachersTypeCount(user_data) {
      this.loading3 = true;
      axios
        .get(
          route("datacollection.admin.school.getTeachingStaffsCount", {
            school_id: user_data,
          })
        )
        .then((res) => {
          this.TeachersTypeCount = res.data.data;
          // this.viewTeaching = res.data.viewTeaching;

          if (this.TeachersTypeCount) {
            this.addedTeachersCount =
              Number(this.TeachersTypeCount[0].MALE) +
              Number(this.TeachersTypeCount[0].FEMALE);
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading3 = false;
        });
    },

    getNonTeachersTypeCount(user_data) {
      this.loading3 = true;
      axios
        .get(
          route("datacollection.admin.school.getNonTeachingStaffsCount", {
            school_id: user_data,
          })
        )
        .then((res) => {
          this.NonTeachersTypeCount = res.data.data;
          // this.viewNonTeaching = res.data.view_non_teaching

          if (this.NonTeachersTypeCount) {
            this.addedNonTeachersCount =
              Number(this.NonTeachersTypeCount[0].MALE) +
              Number(this.NonTeachersTypeCount[0].FEMALE);
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.loading3 = false;
        });
    },

    getTeacherQualificationCount(user_data) {
      this.loading3 = true;
      axios
        .get(
          route("datacollection.admin.school.getTeacherQualificationCount", {
            school_id: user_data,
          })
        )
        .then((res) => {
          this.QualificationCount = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading3 = false;
        });
    },
    setCurrentLearnerAnalyticsBySchool(data, type, index) {
      this.currentData.data = data;
      this.currentData.classDetails = data.class_details[index];
      this.currentData.type = type;
      this.currentData.sessTerm = this.filters.session_term_id;
      this.$bvModal.show("school-breakdown");
    },
    getClassTeacher(class_id) {
      axios
        .get(
          route("datacollection.admin.school.getClassTeacher", {
            class_id: class_id,
            school_id: this.user_data,
          })
        )
        .then((res) => {
          this.classTeacher = res.data;
        })
        .catch((err) => {})
        .finally(() => {});
    },

    getClassPerformance(class_id = null) {
      // alert(this.filters.session_term_id);
      axios
        .get(
          route("datacollection.admin.school.getClassPerformance", {
            class_id: class_id,
            school_id: this.user_data,
            sess_term_id: this.filters.session_term_id,
          })
        )
        .then((res) => {
          this.classPerformance = res.data;
          // this.chartdata.datasets[0].label = "TOTAL";
          this.classChartData.labels = res.data.SUBJECTS;
          this.classChartData.datasets[1].label = "FAIL_PERC";
          this.classChartData.datasets[1].data = res.data.FAIL_PERC;
          this.classChartData.datasets[0].label = "PASS_PERC";
          this.classChartData.datasets[0].data = res.data.PASS_PERC;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading1 = false;
          this.chatComponentKey1 += 1;
        });
    },
    setClassId(sch_type) {
      if (sch_type == 4) {
        var class_id = 11;
        this.filters.classes_id = class_id;
        this.getClassPerformance(class_id);
        this.getTeacherWithPerformance(class_id);
        this.getClassTeacher(class_id);
      }
      if (sch_type == 3) {
        var class_id = 14;
        this.filters.classes_id = class_id;
        this.getClassPerformance(class_id);
        this.getTeacherWithPerformance(class_id);
        this.getClassTeacher(class_id);
      }
      if (sch_type == 2) {
        var class_id = 11;
        this.filters.classes_id = class_id;
        this.getClassPerformance(class_id);
        this.getTeacherWithPerformance(class_id);
        this.getClassTeacher(class_id);
      }
      if (sch_type == 1) {
        var class_id = 1;
        this.filters.classes_id = class_id;
        this.getClassPerformance(class_id);
        this.getTeacherWithPerformance(class_id);
        this.getClassTeacher(class_id);
      }
    },
    getTeacherWithPerformance(class_id) {
      axios
        .get(
          route("datacollection.admin.school.getSubjectTeacherPerf", {
            school_id: this.user_data,
            class_id: class_id,
          })
        )
        .then((res) => {
          this.subjectTeacherWithPer = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading1 = false;
          this.chatComponentKey1 += 1;
        });
    },

    getRatio() {
      axios
        .get(
          route("datacollection.admin.school.getRatio", {
            school_id: this.user_data,
          })
        )
        .then((res) => {
          this.class_student_ratio = res.data.class_student_ratio;
          this.student_teacher_ratio = res.data.student_teacher_ratio;
        })
        .catch((err) => {})
        .finally(() => {});
    },
    getSchQuota() {
      axios
        .get(
          route("datacollection.admin.school.getQuota", {
            school_id: this.user_data,
            sess_term_id: this.filters.session_term_id,
          })
        )
        .then((res) => {
          this.quota_used = res.data.quota_used;
          this.schoolQuota = res.data.schoolQuota;
          this.cut_off = res.data.cut_off;
        })
        .catch((err) => {})
        .finally(() => {});
    },
  },
  computed: {},
  mounted() {
    this.getSchoolType();
    this.getAppointment(this.user_data);
    this.getSchoolOwner(this.user_data);
    // this.getSchoolClasses()
    this.getSchoolDetails(this.user_data);
    this.getTeachersTypeCount(this.user_data),
      this.getNonTeachersTypeCount(this.user_data),
      this.getSessionTerm();
    this.getSchoolType();
    this.getTeacherQualificationCount(this.user_data),
      (this.filters.session_term_id = this.$page.props.active_session.id);
    // console.log(this.filters.session_term_id)
    this.getClassDistribution(this.filters.session_term_id);
    this.getChatData();
    this.getSchoolClasses();
    this.getRatio();
    this.getSchQuota();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
  
<style scoped>
.appointment-wrapper p {
  line-height: 1.7;
}
.text-info {
  color: #023cc1 !important;
}
.text-primary {
  color: #0a160b !important;
}

.action_div .dropdown-toggle::after {
  display: none !important;
}

.space_up {
  padding-top: 19px;
}

@media only screen and (max-width: 850px) {
  .mobile_screen {
    justify-content: center;
  }
}
</style>
  