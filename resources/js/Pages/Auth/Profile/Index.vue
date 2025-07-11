<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <div class="content">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <div class="row">
        <div class="col-sm-4 mb-2">
          <center>
            <img
              class="shadow-sm"
              :src="
                user.image
                  ? user.image
                  : 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSyudBxqf1sdD2e3L4nI3nqsMt1_tceOyuZ7A&usqp=CAU'
              "
              alt="Avatar 5"
              style="
                width: 300px;
                height: 300px;
                border: 4px solid #eee;
                border-radius: 15px;
              "
            />
          </center>
        </div>
        <div class="col-sm-8 mb-2">
          <div class="row">
            <div class="col-sm-12">
              <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-header-tab card-header">
                  <div
                    class="card-header-title font-size-lg text-capitalize font-weight-normal"
                  >
                    <i
                      class="header-icon lnr-list icon-gradient bg-amy-crisp"
                    ></i>
                    Basic Information
                  </div>

                  <div
                    class="btn-actions-pane-right text-capitalize actions-icon-btn"
                  >
                    <button v-if="user.user_type_id == 7"
                          type="button"
                          class="btn btn-alternate"
                          @click="
                            $bvModal.show('edit-profile');
                            getCurrent(user);
                          "
                        >
                          <span>Edit Phone and Email</span>
                    </button>
                    <b-dropdown
                      toggle-class="btn-icon btn-icon-only"
                      variant="link"
                      right
                      v-else
                    >
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('change-pic')"
                          v-if="user.id == $page.props.auth.user.id && user.user_type_id != 7"
                        >
                          <span>Change Profile picture</span>
                        </button>

                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="
                            $bvModal.show('edit-profile');
                            getCurrent(user);
                          "
                          v-if="user.id == $page.props.auth.user.id"
                        >
                          <span>Edit Basic Information</span>
                        </button>

                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('change-password')"
                          v-if="user.id == $page.props.auth.user.id"
                        >
                          <span>Change Password</span>
                        </button>
                        <!-- <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                        >
                          <span>Print Profile</span>
                        </button> -->
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="doLoginAs(user)"
                          v-if="
                            has_permission('core.users.teachers.login_as') ||
                            has_permission('core.users.students.login_as') &&
                            user.user_type_id != 7
                          "
                        >
                          <span
                            >Login As <br /><span class="badge badge-success"
                              >{{ user.lname }} {{ user.mname }}</span
                            ></span
                          >
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </div>
                <div class="card-body">
                  <div class="row">
                    <div class="col-md-6 mb-4" v-if="user.user_type_id == 4">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text"> LIN</span>
                        </div>
                        <input
                          name
                          id
                          class="form-control"
                          v-model="user.userid"
                          disabled
                        />
                      </div>
                    </div>
                    <div
                      class="col-md-6 mb-4"
                      v-else-if="user.user_type_id == 3"
                    >
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text"> OG Number</span>
                        </div>
                        <input
                          name
                          id
                          class="form-control"
                          v-model="user.userid"
                          disabled
                        />
                      </div>
                    </div>

                    <div
                      class="col-md-6 mb-4"
                      v-else-if="user.user_type_id == 7"
                    >
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text"> OGUNTEACH Number</span>
                        </div>
                        <input
                          name
                          id
                          class="form-control"
                          v-model="user.userid"
                          disabled
                        />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4" v-else>
                      <div class="input-group"> 
                        <div class="input-group-prepend">
                          <span class="input-group-text"> Staff ID</span>
                        </div>
                        <input
                          name
                          id
                          class="form-control"
                          v-model="user.userid"
                          disabled
                        />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4">
                      <div class="input-group" v-if="user.fname">
                        <div class="input-group-prepend">
                          <span class="input-group-text">First Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="user.fname"
                          disabled
                          required
                        />
                      </div>
                      <div class="input-group" v-else>
                        <div class="input-group-prepend">
                          <span class="input-group-text">First Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          disabled
                          required
                        />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4">
                      <div class="input-group" v-if="user.lname">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Last Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="user.lname"
                          disabled
                          required
                        />
                      </div>
                      <div class="input-group" v-else>
                        <div class="input-group-prepend">
                          <span class="input-group-text">Last Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          disabled
                          required
                        />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4">
                      <div class="input-group" v-if="user.mname">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Other Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="user.mname"
                          disabled
                          required
                        />
                      </div>
                      <div class="input-group" v-else>
                        <div class="input-group-prepend">
                          <span class="input-group-text">Other Name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          disabled
                          required
                        />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4">
                      <div class="input-group" v-if="user.email">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Email</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="user.email"
                          disabled
                          required
                        />
                      </div>
                      <div class="input-group" v-else>
                        <div class="input-group-prepend">
                          <span class="input-group-text">Email</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          disabled
                          required
                        />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4">
                      <div class="input-group" v-if="user.phone">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Phone</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="user.phone"
                          disabled
                          required
                        />
                      </div>
                      <div class="input-group" v-else>
                        <div class="input-group-prepend">
                          <span class="input-group-text">Phone</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          disabled
                          required
                        />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4">
                      <div class="input-group" v-if="user.sex">
                        <div class="input-group-prepend">
                          <span class="input-group-text"> Sex</span>
                        </div>
                        <input
                          class="form-control"
                          v-model="user.sex"
                          disabled
                        />
                      </div>
                      <div class="input-group" v-else>
                        <div class="input-group-prepend">
                          <span class="input-group-text"> Sex</span>
                        </div>
                        <input class="form-control" disabled />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text"> State of origin</span>
                        </div>
                        <input
                          name
                          id
                          class="form-control"
                          :value="
                            user.lga &&
                            user.lga.state.stname +
                              ' (' +
                              user.lga.lganame +
                              ')'
                          "
                          disabled
                        />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4">
                      <div class="input-group" v-if="user.dob">
                        <div class="input-group-prepend">
                          <span class="input-group-text"> Dob</span>
                        </div>
                        <input
                          name
                          id
                          class="form-control"
                          v-model="user.dob"
                          disabled
                        />
                      </div>
                      <div class="input-group" v-else>
                        <div class="input-group-prepend">
                          <span class="input-group-text"> Dob</span>
                        </div>
                        <input name id class="form-control" disabled />
                      </div>
                    </div>

                    <div class="col-md-6 mb-4">
                      <div class="input-group" v-if="user.religion">
                        <div class="input-group-prepend">
                          <span class="input-group-text"> Religion</span>
                        </div>
                        <input
                          name
                          id
                          class="form-control"
                          v-model="user.religion"
                          disabled
                        />
                      </div>
                      <div class="input-group" v-else>
                        <div class="input-group-prepend">
                          <span class="input-group-text"> Religion</span>
                        </div>
                        <input name id class="form-control" disabled />
                      </div>
                    </div>

                    <div class="col-md-12 mb-4">
                      <div class="input-group" v-if="user.address">
                        <div class="input-group-prepend">
                          <span class="input-group-text"> Home Address</span>
                        </div>
                        <textarea
                          name
                          id
                          class="form-control"
                          v-model="user.address"
                          disabled
                        ></textarea>
                      </div>
                      <div class="input-group" v-else>
                        <div class="input-group-prepend">
                          <span class="input-group-text"> Home Address</span>
                        </div>
                        <textarea
                          name
                          id
                          class="form-control"
                          disabled
                        ></textarea>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="d-block text-right card-footer"></div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-12" v-if="user.user_type && user.user_type_id == 3">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Teacher's Information &nbsp;
                <span class="badge badge-danger"> {{ user.userid }}</span>
              </div>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-8 mb-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Current School name</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="user.teacher.school.school_name"
                      disabled
                      required
                    />
                  </div>
                </div>
                <div class="col-md-4 mb-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School category</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="user.teacher.school.school_category"
                      disabled
                      required
                    />
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-md-4 mb-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Is school admin</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="user.teacher.is_school_admin"
                      disabled
                      required
                    />
                  </div>
                </div>
                <div class="col-md-4 mb-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Staff type</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="user.teacher.type"
                      disabled
                      required
                    />
                  </div>
                </div>
                <div class="col-md-4 mb-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Is model</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="user.teacher.school.is_model"
                      disabled
                    />
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-4 mb-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"
                        >Date of first appointment</span
                      >
                    </div>
                    <input
                      type="date"
                      class="form-control"
                      v-model="user.teacher.date_of_first_appointment"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-md-4 mb-4">
                  <div
                    class="input-group"
                    v-if="user.teacher.employment_status"
                  >
                    <div class="input-group-prepend">
                      <span class="input-group-text">Employment Status</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="user.teacher.employment_status.name"
                      disabled
                    />
                  </div>

                  <div class="input-group" v-else>
                    <div class="input-group-prepend">
                      <span class="input-group-text">Employment Status</span>
                    </div>
                    <input type="text" class="form-control" disabled />
                  </div>
                </div>
                <div class="col-md-4 mb-4">
                  <div
                    class="input-group"
                    v-if="user.teacher.teacher_specialization"
                  >
                    <div class="input-group-prepend">
                      <span class="input-group-text">Specialization</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="user.teacher.teacher_specialization.name"
                      disabled
                    />
                  </div>

                  <div class="input-group" v-else>
                    <div class="input-group-prepend">
                      <span class="input-group-text">Specialization</span>
                    </div>
                    <input type="text" class="form-control" disabled />
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-4" v-if="user.teacher.teachers_grade">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Grade</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="user.teacher.teachers_grade.name"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-md-6 mb-4" v-else>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Grade</span>
                    </div>
                    <input type="text" class="form-control" disabled />
                  </div>
                </div>

                <div class="col-md-6 mb-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"
                        >Date Posted to School</span
                      >
                    </div>
                    <input
                      type="date"
                      class="form-control"
                      v-model="user.teacher.date_posted_to_school"
                      disabled
                    />
                  </div>
                </div>
              </div>
              <div
                class="row"
                v-for="(qns, i) in user.teacher.teachers_qualification"
                :key="i"
                :value="qns.id"
              >
                <div
                  class="col-md-4 mb-4"
                  v-if="user.teacher.teachers_qualification"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Qualification</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="qns.teachers_qualification.name"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-md-4 mb-4" v-else>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Qualification</span>
                    </div>
                    <input type="text" class="form-control" disabled />
                  </div>
                </div>

                <div
                  class="col-md-4 mb-4"
                  v-if="user.teacher.teachers_qualification"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Qualification Year</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="qns.year"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-md-4 mb-4" v-else>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Qualification Year</span>
                    </div>
                    <input type="text" class="form-control" disabled />
                  </div>
                </div>

                <div
                  class="col-md-4 mb-4"
                  v-if="user.teacher.teachers_qualification"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"
                        >Highest Qualification
                      </span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="qns.is_highest"
                      disabled
                    />
                  </div>
                </div>
                <div class="col-md-4 mb-4" v-else>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text"
                        >Highest Qualification
                      </span>
                    </div>
                    <input type="text" class="form-control" disabled />
                  </div>
                </div>
              </div>
            </div>
            <div class="d-block text-right card-footer"></div>
          </div>
        </div>

        <!-- Transfer History -->
        <div class="col-sm-12" v-if="user.user_type && user.user_type_id == 3">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Teacher's Transfer History
              </div>
            </div>
            <div class="card-body">
              <!-- <div class="container"> -->
              <div class="row">
                <div class="col-md-12">
                  <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                      <thead class="text-center">
                        <th>#</th>
                        <!-- <th>Teacher Details</th> -->
                        <th class="text-center">Transferred from</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Transferred to</th>
                      </thead>
                      <tbody>
                        <tr v-for="(user, index) in transfer_list" :key="index">
                          <td>{{ index + 1 }}</td>
                          <td>
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    width="42"
                                    height="50"
                                    :src="user && user.prev_sch_logo"
                                    alt=""
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{ user && user.prev_sch_name }}
                                    <span class="badge badge-danger">{{
                                      user && user.prev_sch_code
                                    }}</span>
                                  </div>

                                  <div class="widget-subheading">
                                    {{ user && user.prev_sch_lga + " LGA" }}
                                    &nbsp; ( {{ user && user.old_sch_type }} )
                                  </div>
                                </div>
                              </div>
                            </div>
                          </td>
                          <td
                            class="text-center"
                            style="vertical-align: middle"
                          >
                            {{ user.session_name }}
                            <div
                              :class="{
                                'text-info': user.status == 'pending',
                                'text-danger': user.status == 'declined',
                                'text-success': user.status == 'approved',
                              }"
                            >
                              <i
                                class="fa fa-arrow-right fa-2x mt-2 mb-2"
                                aria-hidden="true"
                              ></i>
                            </div>
                            <span
                              class="badge"
                              :class="{
                                'badge-info': user.status == 'pending',
                                'badge-danger': user.status == 'declined',
                                'badge-success': user.status == 'approved',
                              }"
                            >
                              {{ user.status }}
                            </span>
                          </td>
                          <td>
                            <div class="widget-content p-0">
                              <div class="widget-content-wrapper">
                                <div class="widget-content-left mr-3">
                                  <img
                                    width="42"
                                    height="50"
                                    :src="user && user.new_sch_logo"
                                    alt=""
                                    class="rounded"
                                  />
                                </div>
                                <div class="widget-content-left">
                                  <div class="widget-heading">
                                    {{ user && user.new_sch_name }}
                                    <span class="badge badge-danger">{{
                                      user && user.new_sch_code
                                    }}</span>
                                  </div>

                                  <div class="widget-subheading">
                                    {{ user && user.new_sch_lga + " LGA" }}
                                    &nbsp; ( {{ user && user.new_sch_type }} )
                                  </div>
                                </div>
                              </div>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
              <!-- </div> -->
            </div>
            <div class="d-block text-right card-footer"></div>
          </div>
        </div>

        <div class="col-sm-12" v-if="user.user_type_id == 3">
          <SubjectTeachingHistory :user_id="user.id" />
        </div>

        <div class="col-sm-12" v-if="user.user_type_id == 3">
          <ClassTeachingHistory :user_id="user.id" />
        </div>

        <div
          class="col-sm-12"
          v-else-if="user.user_type && user.user_type.user_type_id == 1"
        >
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Ministry Staff's Information
              </div>

              <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-profile')"
                        >
                          <span>Edit Profile Details</span>
                        </button>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('change-password')"

                        >
                          <span>Change Password</span>
                        </button>


                      </div>
                    </b-dropdown>
                  </div> -->
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-6 mb-4">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Staff type</span>
                    </div>
                    <input
                      type="text"
                      class="form-control"
                      v-model="user.ministry_staff.staff_type"
                      disabled
                      required
                    />
                  </div>
                </div>

                <div
                  class="col-md-6 mb-4"
                  v-if="user.ministry_staff.staff_type == 'zonal'"
                >
                  <div class="row">
                    <div class="col-md-6">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">State</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="user.ministry_staff.lga.state.stname"
                          disabled
                          required
                        />
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="input-group">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Lga name</span>
                        </div>
                        <input
                          type="text"
                          class="form-control"
                          v-model="user.ministry_staff.lga.lganame"
                          disabled
                          required
                        />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- <div class="row"> -->
              <!-- <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">DOB</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.dob"

                              disabled
                              required
                            />
                          </div>
                        </div> -->

              <!-- <div class="col-md-6 mb-4">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Sex</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="user.sex"
                              disabled
                              required
                            />
                          </div>
                        </div> -->
              <!-- </div> -->
            </div>
            <div class="d-block text-right card-footer"></div>
          </div>
        </div>
        <div
          class="col-sm-12"
          v-else-if="user.user_type && user.user_type_id == 5"
        >
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Parent's Information
              </div>
            </div>
            <div class="card-body">
              <div class="row" v-if="user.attached_students">
                <div
                  class="col-md-4 mt-4"
                  v-for="(w, i) in user.attached_students"
                  :key="i"
                >
                  <div class="card bg-dark text-white">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-4">
                          <img
                            v-if="w.image"
                            :src="w.image"
                            style="width: 100px; height: 100px"
                            alt="Avatar 5"
                          />
                          <img
                            v-else
                            src="https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848"
                            style="max-width: 100%; max-height: 300px"
                            alt="Avatar 5"
                          />
                        </div>
                        <div class="col-md-8">
                          <h5 class="widget-heading">
                            {{ w.lname + " " + w.fname + " " + w.mname }}
                          </h5>
                          <p>
                            {{ w.email }}
                          </p>
                          <p>
                            {{ w.phone }}
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="card-footer justify-content-between">
                      <inertia-link
                        :href="profileLink(w.id)"
                        class="btn btn-warning btn-sm"
                      >
                        View profile
                      </inertia-link>

                      <button
                        @click="doLoginAs(w)"
                        class="btn btn-warning btn-sm"
                        v-if="has_permission('core.users.teachers.login_as')"
                      >
                        Login as
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-block text-right card-footer"></div>
          </div>
        </div>
        <div class="col-sm-12" v-else>
          <div class="card-hover-shadow-2x mb-3 card" v-if="1==0">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Student's parent information
              </div>
            </div>
            <div class="card-body">
              <div class="row" v-if="user.attached_parents">
                <div
                  class="col-md-4 mt-4"
                  v-for="(w, i) in user.attached_parents"
                  :key="i"
                >
                  <div class="card bg-dark text-white">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-4">
                          <img
                            v-if="w.image"
                            :src="w.image"
                            style="width: 100px; height: 100px"
                            alt="Avatar 5"
                          />
                          <img
                            v-else
                            src="https:09//res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png"
                            style="max-width: 100%; max-height: 300px"
                            alt="Avatar 5"
                          />
                        </div>
                        <div class="col-md-8">
                          <h5 class="widget-heading">
                            {{ w.lname + " " + w.fname + " " + w.mname }}
                          </h5>
                          <p>
                            {{ w.email }}
                          </p>
                          <p>
                            {{ w.phone }}
                          </p>
                        </div>
                      </div>
                    </div>
                    <div class="card-footer justify-content-between">
                      <inertia-link
                        :href="profileLink(w.id)"
                        class="btn btn-warning btn-sm"
                      >
                        View profile
                      </inertia-link>

                      <button
                        @click="doLoginAs(w)"
                        class="btn btn-warning btn-sm"
                        v-if="has_permission('core.users.teachers.login_as')"
                      >
                        Login as
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="d-block text-right card-footer"></div>
          </div>
          <div class="card-hover-shadow-2x mb-3 card" v-if="1==0">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                Student's school information
              </div>

              <div
                class="btn-actions-pane-right text-capitalize actions-icon-btn"
                v-if="user.principal_info != null"
              >
                <b-dropdown
                  toggle-class="btn-icon btn-icon-only"
                  variant="link"
                  right
                >
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div v-if="has_permission('core.users.teachers.login_as')">
                    <button
                      type="button"
                      tabindex="0"
                      class="dropdown-item"
                      @click="do_LoginAs(user.principal_info.user_id)"
                    >
                      <span>Login As Principal/Head Teacher</span>
                    </button>
                    <!-- <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('change-password')"

                        >
                          <span>Login As Class Teacher</span>
                        </button> -->
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body row">
              <div
                class="px-3 mb-3 card-header-title font-size-lg text-capitalize font-weight-normal col-md-12 col-12"
              >
                <!-- <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i> -->
                Current school as at ({{
                  user.active_session &&
                  user.active_session.session.session_name +
                    " " +
                    user.active_session.term.term_name
                }})
              </div>
              <div class="col-md-8 col-12">
                <div class="card shadow-sm mb-3">
                  <div class="card-body">
                    <div class="row px-3 pb-3">
                      <div class="col-md-2">
                        <img
                          class="img-fluid"
                          :src="user.student?.school.school_logo"
                          :alt="user.student?.school.school_name"
                        />
                      </div>
                      <div class="col-md-10">
                        <h4>{{ user.student?.school.school_name }}</h4>
                        <p>
                          {{ user.student?.school.school_email }},
                          {{ user.student?.school.school_code }}
                        </p>
                        <p>{{ user.student?.school.school_phone }}</p>
                        <p>{{ user.student?.school.lga.lganame + " LGA" }}</p>
                        <p>{{ user.student?.school.address }}</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-12">
                <div class="row">
                  <div class="col-md-12 col-12">
                    <div class="card shadow-sm mb-4">
                      <div class="card-body">
                        <div class="row justify-content-center">
                          <div
                            class="col-md-12"
                            v-if="user.principal_info != null"
                          >
                            <p>
                              <b>Principal:</b>
                              {{ user.principal_info.user.fname }}
                              {{ user.principal_info.user.mname }}
                              {{ user.principal_info.user.lname }}
                            </p>
                            <p>
                              <b>Email:</b> {{ user.principal_info.user.email }}
                            </p>
                            <p>
                              <b>Phone No:</b>
                              {{ user.principal_info.user.phone }}
                            </p>
                          </div>
                          <div
                            class="badge badge-info p-3 ml-2 text-center"
                            v-else
                          >
                            <p>Principal/Head Teacher Is Yet To Be Assigned</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- <div class="col-md-12 col-12">

                    <div class="card shadow-sm mb-2">
                      <div class="card-body ">
                        <div class="row justify-content-center">
                          <div class="col-md-12 " v-if="user.principal_info !=null">
                            <p>Principal: {{user.principal_info.user.fname}} {{user.principal_info.user.mname}} {{user.principal_info.user.lname}}</p>
                            <p>Email: {{user.principal_info.user.email}}</p>
                            <p>Phone No: {{user.principal_info.user.phone}}</p>
                          </div>
                          <div class="badge badge-info p-3 ml-2" >
                            Class Teacher Is Yet To Be Assigned
                          </div>
                        </div>
                      </div>
                    </div>
                  </div> -->
                </div>
              </div>
              <div class="col-md-12 col-12">
                <div
                  class="px-3 card-header-title font-size-lg text-capitalize font-weight-normal"
                >
                  Class Registration History
                </div>
                <div class="col-md-12 mt-4">
                  <div class="row">
                    <div class="col-md-12 mb-3">
                      <div class="shadow-sm table-responsive-sm">
                        <table
                          class="table table-sm table-striped table-bordered table-hover"
                          v-if="user?.classes?.data"
                        >
                          <thead>
                            <tr>
                              <th>Session</th>
                              <th>School info</th>
                              <th>Class info</th>
                              <!-- <th>Status</th> -->
                              <th>Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr v-for="(cl, i) in user?.classes?.data" :key="i">
                              <td>
                                {{ cl.session_name + " " + cl.term_name }}
                              </td>
                              <td>
                                <div class="widget-content p-0">
                                  <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                      <img
                                        width="42"
                                        height="50"
                                        :src="cl.school_logo"
                                        alt=""
                                        class="rounded"
                                      />
                                    </div>
                                    <div class="widget-content-left">
                                      <div class="widget-heading">
                                        {{ cl.school_name }}
                                      </div>
                                      <div class="widget-subheading mb-1">
                                        {{ cl.lganame + " LGA" }}
                                      </div>
                                      <div
                                        class="badge badge-info text-white"
                                        v-if="user.principal_info != null"
                                      >
                                        <a
                                          v-if="
                                            $page.props.auth.user
                                              .user_type_id == 1
                                          "
                                          :href="
                                            '/profile/' +
                                            user.principal_info.user_id
                                          "
                                          style="text-decoration: none"
                                          class="decorate"
                                          target="_blank"
                                        >
                                          {{
                                            " School Principal: " +
                                            user.principal_info.user.fname
                                          }}
                                          {{ user.principal_info.user.mname }}
                                          {{ user.principal_info.user.lname }}
                                        </a>
                                      </div>
                                      <div class="badge badge-info" v-else>
                                        Principal/Head Teacher Not Assigned
                                      </div>
                                      <div class="widget-subheading">
                                        {{ cl.school_type }}
                                      </div>
                                    </div>
                                    <div class="widget-content-right">
                                      <div class="badge badge-danger">
                                        {{ cl.school_code }}
                                      </div>
                                    </div>
                                  </div>
                                </div>
                              </td>
                              <td>
                                <div class="widget-subheading mb-4">
                                  {{ cl.programme_name }} ({{
                                    cl.class_name + " " + cl.desc_name
                                  }})
                                </div>
                                <div
                                  class="widget-subheading badge badge-info text-white"
                                  v-if="user.principal_info != null"
                                >
                                  <a
                                    v-if="
                                      $page.props.auth.user.user_type_id == 1
                                    "
                                    :href="
                                      '/profile/' + cl.class_teacher.user.id
                                    "
                                    style="text-decoration: none"
                                    class="decorate"
                                    target="_blank"
                                  >
                                    {{
                                      " Class Teacher: " +
                                      cl.class_teacher.user.fname
                                    }}
                                    {{ cl.class_teacher.user.mname }}
                                    {{ cl.class_teacher.user.lname }}
                                  </a>
                                </div>
                                <div class="badge badge-info" v-else>
                                  Class Teacher Not Assigned
                                </div>
                              </td>
                              <!-- <td class="pt-3">
                                <span class="badge badge-warning" v-if="i == 0"
                                  >Active</span
                                >
                                <span class="badge badge-info" v-else
                                  >Inactive</span
                                >
                              </td> -->

                              <td>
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
                                      >
                                        <a
                                          style="width: 100% !important"
                                          :href="
                                            '/result/client/dossier/' + user.id
                                          "
                                          class="profile"
                                          target="tabs"
                                          >View Result</a
                                        >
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
                  </div>
                </div>
              </div>
            </div>
            <div class="d-block text-right card-footer"></div>
          </div>
        </div>
      </div>
    </div>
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
          id: user.id,
          img: user.image,
          type: user.user_type.user_type_name,
        }"
        @update-image="getUser"
      />
    </b-modal>

    <!-- End Profile picture modal -->
    <!-- Edit Profile modal  -->
    <b-modal id="edit-profile" size="lg" hide-footer title="Edit Profile">
      <EditProfile
        :my_modal="this.$bvModal"
        :user="user"
        @update-user="getUser"
        :data="edit_teacher"
      />
    </b-modal>

    <b-modal
      id="edit-teacher-info"
      size="lg"
      hide-footer
      title="Edit Teacher's Information"
    >
      <EditTeacherInfo :my_modal="this.$bvModal" :data="edit_teacher" />
    </b-modal>
    <!-- End Profile modal -->

    <!-- Change Password modal  -->
    <b-modal id="change-password" hide-footer title="Change Password">
      <ChangePassword
        :my_modal="this.$bvModal"
        :user="user"
        @password-changed="getUser"
      />
    </b-modal>
    <!-- End Change Password modal -->
  </div>
</template>




<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import Tabs from "vue-tabs-with-active-line";
import ChangePassword from "./ChangePassword.vue";
import EditProfile from "./EditProfile.vue";
import ChangeImage from "./ChangeImage.vue";
import SubjectTeachingHistory from "./SubjectTeachingHistory.vue";
import ClassTeachingHistory from "./ClassTeachingHistory.vue";
// import ImageUpload from "@/components/App/Setup/InstitutionSetup/ImageUpload.vue";
import VueCircle from "vue2-circle-progress";
import { library } from "@fortawesome/fontawesome-svg-core";
import toastr from "toastr";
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
  props: {
    id: {},
    user_data: Object,
  },
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    Tabs,
    VueCircle,
    SubjectTeachingHistory,
    ClassTeachingHistory,
    EditProfile,
  },
  layout: (h, page) => h(Main, [page]),
  data: function () {
    return {
      heading: "Profile ",
      subheading: "Manage Profile Information",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      loading: false,
      slickOptions2: {
        slidesToShow: 1,
        dots: true,
      },
      transfer_list: {},
      fileName: "Select an image...",
      filetype: "",
      formTitle: "Upload Image ",
      imgType: "image/x-png,image/gif,image/jpeg",
      img: "",
      my_modal: Object,
      user: {},
      picLoading: false,
      form: new Form({
        img: "",
        id: "",
        // title: "",
      }),
      getTeachingHistory: "",
      edit_teacher: {},
    };
  },

  methods: {
    getCurrent(data) {
      this.edit_teacher = data;
    },

    getImwata(data) {
      this.form.img = data;
      this.form.id = this.id;
    },
    profileLink(id) {
      let profile_link = this.route("profile", { user_id: id });
      return profile_link;
    },

    getUser() {
      this.$inertia.visit(this.route("profile", { user_id: this.user.id }));
    },

    doLoginAs(rec) {
      this.$swal({
        icon: "info",
        title: "Login As " + rec.lname + " " + rec.fname,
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
            data: { id: rec.id },
            onFinish: (page) => {
              location.reload();
            },
          });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
        }
      });
    },

    do_LoginAs(id) {
      this.$swal({
        icon: "info",
        title: "Login As Principal",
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

    getSubjectAllocation() {
      this.loading = true;
      axios
        .get(route("profile.getSubjectAllocation"), { user_id: this.user.id })
        .then((res) => {
          this.SubjectAllocation = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    getDetails(teacher_id) {
      // alert(teacher_id);
      axios
        .get("/staff_transfer/searchedTeacher/" + teacher_id)
        .then((res) => {
          this.transfer_list = res.data.tranfer_history;
        })
        .catch((err) => {})
        .finally(() => {
          //  this.searchLoading = false;
        });
    },

    // getAllTeachingHistory(user){

    //   this.loading = true;
    //   axios
    //     .get(route("core.users.teachers.teaching_history"), { user_id: user } )
    //     .then((res) => {
    //      this.getTeachingHistory = res.data
    //       console.log(this.getTeachingHistory);
    //     })
    //     .catch((err) => {})
    //     .finally(() => {
    //       this.loading = false;
    //     });
    // }
  },
  mounted: function () {
    // this.getUser();
    // console.log()
    this.user = this.user_data;
    this.getDetails(this.user.userid);
    // alert(this.user.userid)
  },
};
</script>
<style scoped>
.profile {
  color: #16181b !important;
}

.profile:hover {
  text-decoration: none !important;
}

.img {
  width: 40px;
  height: 40px;
}

.decorate {
  color: white;
}

.decorate:hover {
  color: yellow;
}
</style>

