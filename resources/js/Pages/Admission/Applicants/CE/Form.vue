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
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="
                  card-header-title
                  font-size-lg
                  text-capitalize
                  font-weight-normal
                "
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Form
              </div>
            </div>
            <div class="card-body">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <section>
                <h5>A. GENERAL INFROMATION</h5>
                <p>
                  Please note that this form is not a guarantee of admission
                  into any of the Ogun State Model Colleges but your eligibility
                  for writing the screening test. Therefore ensure that you fill
                  appropriately and submit after completion.
                </p>
                <p>
                  Ensure that you enter your preferred school of choice and
                  other available options to allow shedding of candidates in
                  case the 1st choice is filled-up as request for change of
                  choice of school shall not be entertained without valid
                  reason(s). Your 1st choice of school will automatically serve
                  as your Examination Centre.
                </p>
                <p>
                  Candidates are to give full, correct and detailed information
                  where necessary. Otherwise, the application will be invalid.
                </p>
                <br />
                <p>Thank you</p>
              </section>
              <form @submit.prevent="submitApplication">
                <section>
                  <h5>B. CANDIDATE’S PERSONAL INFORMATION</h5>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="
                          card-header-title
                          font-size-lg
                          text-capitalize
                          font-weight-normal
                        "
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Personal Information
                      </div>
                    </div>
                    <div class="card-body">
                      <div
                        class="
                          alert alert-warning alert-dismissible
                          fade
                          show
                          px-3
                        "
                        role="alert"
                        v-if="hideFormStatus"
                      >
                        <strong>Sorry!</strong>
                        We Noticed that you are already a student in Ogun State,
                        You do not have the liberty to alter some of your
                        information.
                        <strong>({{ form.learner_id }})</strong>
                        <button
                          type="button"
                          class="close"
                          data-dismiss="alert"
                          aria-label="Close"
                        >
                          <span aria-hidden="true">&times;</span>
                        </button>
                      </div>
                      <div class="row">
                        <div class="col-sm-3">
                          <h5>Passport</h5>
                          <div class="mb-3">
                            <img
                              v-if="form.image"
                              :src="form.image"
                              style="max-width: 100%; max-height: 170px"
                            />
                          </div>

                          <UploadPassport
                            :formTitle="formTitle"
                            :imgType="imgType"
                            v-on:imgData="getImgData($event)"
                          />
                        </div>
                        <div class="col-sm-9">
                          <div class="row">
                            <div class="col-sm-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Surname</span>
                                </div>
                                <input
                                  type="text"
                                  class="form-control"
                                  v-model="form.lname"
                                  required
                                  :readonly="hideFormStatus"
                                />
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text"
                                    >First Name</span
                                  >
                                </div>
                                <input
                                  type="text"
                                  class="form-control"
                                  v-model="form.fname"
                                  required
                                  :readonly="hideFormStatus"
                                />
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text"
                                    >Middle Name</span
                                  >
                                </div>
                                <input
                                  type="text"
                                  class="form-control"
                                  v-model="form.mname"
                                  required
                                  :readonly="hideFormStatus"
                                />
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              ARE YOU PHYSICALLY CHALLENGED?
                              <toggle-button
                                v-model="form.physical_challeng"
                                :labels="{
                                  checked: 'Yes',
                                  unchecked: 'No',
                                }"
                                :color="{
                                  checked: '#008000',
                                  unchecked: '#FF0000',
                                }"
                                :width="80"
                                @change="updateSettings($event)"
                              />
                              <div v-if="form.physical_challeng == true">
                                <b-form-group v-slot="{ ariaDescribedby }">
                                  <b-form-checkbox-group
                                    id="checkbox-group-class"
                                    v-model="selectedChallenges"
                                    :aria-describedby="ariaDescribedby"
                                    name="checkbox-group-program"
                                  >
                                    <b-form-checkbox
                                      :value="p.value"
                                      v-for="(p, index) in physicalChallenges"
                                      :key="index"
                                    >
                                      {{ p.name }}
                                    </b-form-checkbox>
                                  </b-form-checkbox-group>
                                </b-form-group>
                              </div>
                            </div>
                            <div class="col-md-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Gender</span>
                                </div>
                                <select
                                  class="form-control custom-select"
                                  v-model="form.gender"
                                  required
                                >
                                  <option value="">-- choose --</option>
                                  <option value="Male">Male</option>
                                  <option value="Female">Female</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text"
                                    >Date of Birth</span
                                  >
                                </div>
                                <input
                                  type="date"
                                  class="form-control"
                                  v-model="form.dob"
                                  required
                                />
                              </div>
                            </div>
                            <div class="col-md-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text"
                                    >State of Origin</span
                                  >
                                </div>
                                <select
                                  v-if="form.lgas == null"
                                  class="form-control custom-select"
                                  v-model="stOrigin"
                                  required
                                  @change="fetchLgaOrigin(stOrigin)"
                                >
                                  <option value="">-- choose --</option>
                                  <option
                                    v-for="state in all_states"
                                    :key="state.id"
                                    :value="state.id"
                                  >
                                    {{ state.stname }}
                                  </option>
                                </select>
                                <select
                                  v-if="form.lgas != null"
                                  class="form-control custom-select"
                                  v-model="form.lgas.state_id"
                                  required
                                  @change="fetchLgaOrigin(form.lgas.state_id)"
                                >
                                  <option value="">-- choose --</option>
                                  <option
                                    v-for="state in all_states"
                                    :key="state.id"
                                    :value="state.id"
                                  >
                                    {{ state.stname }}
                                  </option>
                                </select>
                              </div>
                            </div>
                            <div class="col-md-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span
                                    class="input-group-text"
                                    v-if="lgaLoading == true"
                                  >
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                  </span>
                                  <span class="input-group-text" v-else
                                    >L.G.A Of Origin</span
                                  >
                                </div>
                                <select
                                  class="form-control custom-select"
                                  v-model="form.lga_id"
                                  required
                                >
                                  <option value="">-- choose --</option>
                                  <option
                                    v-for="lga in lgaOrigin"
                                    :key="lga.id"
                                    :value="lga.id"
                                  >
                                    {{ lga.lganame }}
                                  </option>
                                </select>
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text"
                                    >Residential Address</span
                                  >
                                </div>
                                <textarea
                                  type="text"
                                  class="form-control"
                                  v-model="form.address"
                                  required
                                ></textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="
                          card-header-title
                          font-size-lg
                          text-capitalize
                          font-weight-normal
                        "
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Parent/Guardian Information
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-sm-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Full Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="form.p_full_name"
                              required
                            />
                          </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Phone No.</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-mask="'###########'"
                              v-model="form.p_phone"
                              required
                            />
                          </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Address</span>
                            </div>
                            <textarea
                              type="text"
                              class="form-control"
                              v-model="form.p_address"
                              required
                            ></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div v-if="form.learner_id == null" class="card mb-2">
                    <div class="card-header">
                      <div
                        class="
                          card-header-title
                          font-size-lg
                          text-capitalize
                          font-weight-normal
                        "
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Documents
                      </div>
                      <div
                        class="
                          btn-actions-pane-right
                          text-capitalize
                          actions-icon-btn
                        "
                      >
                        <button
                          @click="$bvModal.show('uploadDocument')"
                          type="button"
                          class="btn btn-success"
                        >
                          Upload Document
                        </button>
                      </div>
                    </div>
                    <div class="card-body">
                      <div
                        class="table-responsive-sm"
                        v-if="form.applicant_file_upload.length"
                      >
                        <table class="table table-sm table-striped table-hover">
                          <thead>
                            <tr>
                              <th width="5%">#</th>
                              <th width="35%">Name</th>
                              <th width="35%">File Name</th>
                              <!-- <th width="5%">Link</th> -->
                              <th width="5%">Action</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr
                              v-for="(
                                file, index
                              ) in form.applicant_file_upload"
                              :key="index"
                            >
                              <td>{{ index + 1 }}</td>
                              <td>
                                {{ file.name }}
                              </td>
                              <td>
                                {{ file.filename }}
                              </td>
                              <!-- <td>
                                <a tag:href="" class="text-success">

                                </a>
                              </td> -->
                              <td>
                                <div
                                  class="
                                    btn-actions-pane-right
                                    actions-icon-btn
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
                                        @click="deleteFile(file)"
                                      >
                                        <i class="dropdown-icon lnr-inbox"></i>
                                        <span>Delete</span>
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
                  <div class="card mb-3">
                    <div class="card-header">
                      <div
                        class="
                          card-header-title
                          font-size-lg
                          text-capitalize
                          font-weight-normal
                        "
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        PRIMARY SCHOOL ATTENDED
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="text-right my-3">
                        <button
                          type="button"
                          class="btn btn-sm btn-primary"
                          @click="$bvModal.show('change-school')"
                        >
                          Change To Ogun State School
                        </button>
                      </div>
                      <div class="row" v-if="!form.prev_sch_id">
                        <div class="col-sm-8 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">School Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="form.prev_sch_name"
                              required
                            />
                          </div>
                        </div>
                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >School Category</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.prev_sch_category"
                              required
                            >
                              <option value="">-- choose --</option>
                              <option value="public">Public</option>
                              <option value="private">Private</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Address</span>
                            </div>
                            <textarea
                              type="text"
                              class="form-control"
                              v-model="form.prev_sch_address"
                              required
                            ></textarea>
                          </div>
                        </div>
                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">State</span>
                            </div>
                            <select
                              @change="fetchPrevSchoolLga(prev_school_state)"
                              v-if="form.prev_sch_lgas == null"
                              class="form-control custom-select"
                              v-model="prev_school_state"
                              required
                            >
                              <option value="">-- choose --</option>
                              <option
                                v-for="state in states"
                                :key="state.id"
                                :value="state.id"
                              >
                                {{ state.stname }}
                              </option>
                            </select>
                            <select
                              @change="
                                fetchPrevSchoolLga(form.prev_sch_lgas.state_id)
                              "
                              v-if="form.prev_sch_lgas != null"
                              class="form-control custom-select"
                              v-model="form.prev_sch_lgas.state_id"
                              required
                            >
                              <option value="">-- choose --</option>
                              <option
                                v-for="state in states"
                                :key="state.id"
                                :value="state.id"
                              >
                                {{ state.stname }}
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span
                                class="input-group-text"
                                v-if="lgaLoading == true"
                              >
                                <i class="fa fa-spinner fa-pulse fa-1x"></i>
                              </span>
                              <span class="input-group-text" v-else>LGA</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.prev_sch_lga_id"
                              required
                            >
                              <option value="">-- choose --</option>
                              <option
                                v-for="prevLga in prevSchoolLga"
                                :key="prevLga.id"
                                :value="prevLga.id"
                              >
                                {{ prevLga.lganame }}
                              </option>
                            </select>
                          </div>
                        </div>

                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Year Admitted to Primary One</span
                              >
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-mask="'####'"
                              v-model="form.prev_sch_year_one"
                              required
                            />
                          </div>
                        </div>

                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Present Class</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.prev_sch_cur_class"
                              required
                            >
                              <option value="">-- choose --</option>
                              <option value="Primary 1">Primary 1</option>
                              <option value="Primary 2">Primary 2</option>
                              <option value="Primary 3">Primary 3</option>
                              <option value="Primary 4">Primary 4</option>
                              <option value="Primary 5">Primary 5</option>
                              <option value="Primary 6">Primary 6</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Name of Head Teacher</span
                              >
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="form.prev_sch_head_teacher"
                              required
                            />
                          </div>
                        </div>
                      </div>
                      <div class="row" v-else>
                        <div class="col-sm-12 col-12 mb-3">
                          <div class="alert alert-info">
                            <div class="card">
                              <p class="p-3">PREVIOUS SCHOOL INFORMATION</p>
                              <table class="table table-striped p-3">
                                <tr>
                                  <td>School Name</td>
                                  <td>{{ form.prev_school.school_name }}</td>
                                </tr>
                                <tr>
                                  <td>School Category</td>
                                  <td>{{ form.prev_sch_category }}</td>
                                </tr>
                                <tr>
                                  <td>School Address</td>
                                  <td>{{ form.prev_school.address }}</td>
                                </tr>
                                <tr>
                                  <td>School State/LGA</td>
                                  <td>
                                    {{
                                      form.prev_school.lga.state.stname +
                                      " State"
                                    }}
                                    /{{ form.prev_school.lga.lganame }}
                                  </td>
                                </tr>
                                <tr>
                                  <td>School Head</td>
                                  <td>{{ form.prev_sch_head_teacher }}</td>
                                </tr>
                              </table>
                            </div>
                          </div>
                        </div>
                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Year Admitted to Primary One</span
                              >
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              placeholder="2022"
                              v-mask="'####'"
                              v-model="form.prev_sch_year_one"
                              required
                            />
                          </div>
                        </div>

                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Present Class</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.prev_sch_cur_class"
                              required
                            >
                              <option value="">-- choose --</option>
                              <option value="Primary 1">Primary 1</option>
                              <option value="Primary 2">Primary 2</option>
                              <option value="Primary 3">Primary 3</option>
                              <option value="Primary 4">Primary 4</option>
                              <option value="Primary 5">Primary 5</option>
                              <option value="Primary 6">Primary 6</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-sm-4 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Name of Head Teacher</span
                              >
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="form.prev_sch_head_teacher"
                              required
                            />
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card">
                    <div class="card-header">
                      <div
                        class="
                          card-header-title
                          font-size-lg
                          text-capitalize
                          font-weight-normal
                        "
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        School Choice
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="alert alert-info">
                        Pls choose the choice of school you want to enrol your
                        ward to.<br />
                        <b style="color: red"
                          >Please note that your 1st choice of school will
                          automatically serve as your Examination Centre.</b
                        >
                      </div>
                      <div class="alert alert-success">
                        <h5>1st Choice</h5>
                        <div class="row">
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">L.G.A</span>
                              </div>
                              <select
                                @change="getSchoolChoiceOne(schoolLga1)"
                                class="form-control custom-select"
                                v-model="schoolLga1"
                                v-if="form.school_choice_one == null"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="lga in ogunLgas"
                                  :key="lga.id"
                                  :value="lga.id"
                                >
                                  {{ lga.lganame }}
                                </option>
                              </select>
                              <select
                                @change="
                                  getSchoolChoiceOne(
                                    form.school_choice_one.state_lga_id
                                  )
                                "
                                class="form-control custom-select"
                                v-model="form.school_choice_one.state_lga_id"
                                v-if="form.school_choice_one != null"
                              >
                                <option value="">-- choose --</option>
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
                          <div class="col-sm-8 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span
                                  class="input-group-text"
                                  v-if="getSchoolLoading == true"
                                >
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else
                                  >School</span
                                >
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.sch_choice_one"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sch in schoolOne"
                                  :key="sch.id"
                                  :value="sch.id"
                                >
                                  {{ sch.school_name }}
                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="alert alert-warning">
                        <h5>2nd Choice</h5>
                        <div class="row">
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">L.G.A</span>
                              </div>
                              <select
                                v-if="form.school_choice_two == null"
                                class="form-control custom-select"
                                v-model="schoolLga2"
                                @change="getSchoolChoiceTwo(schoolLga2)"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="lga in ogunLgas"
                                  :key="lga.id"
                                  :value="lga.id"
                                >
                                  {{ lga.lganame }}
                                </option>
                              </select>
                              <select
                                v-if="form.school_choice_two != null"
                                class="form-control custom-select"
                                v-model="form.school_choice_two.state_lga_id"
                                @change="
                                  getSchoolChoiceTwo(
                                    form.school_choice_two.state_lga_id
                                  )
                                "
                              >
                                <option value="">-- choose --</option>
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
                          <div class="col-sm-8 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span
                                  class="input-group-text"
                                  v-if="getSchoolTwoLoading == true"
                                >
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else
                                  >School</span
                                >
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.sch_choice_two"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sch in schoolTwo"
                                  :key="sch.id"
                                  :value="sch.id"
                                >
                                  {{ sch.school_name }}
                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="alert alert-danger">
                        <h5>3rd Choice</h5>
                        <div class="row">
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">L.G.A</span>
                              </div>
                              <select
                                v-if="form.school_choice_three == null"
                                class="form-control custom-select"
                                v-model="schoolLga3"
                                @change="getSchoolChoiceThree(schoolLga3)"
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="lga in ogunLgas"
                                  :key="lga.id"
                                  :value="lga.id"
                                >
                                  {{ lga.lganame }}
                                </option>
                              </select>
                              <select
                                v-if="form.school_choice_three != null"
                                class="form-control custom-select"
                                v-model="form.school_choice_three.state_lga_id"
                                @change="
                                  getSchoolChoiceThree(
                                    form.school_choice_three.state_lga_id
                                  )
                                "
                              >
                                <option value="">-- choose --</option>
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
                          <div class="col-sm-8 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span
                                  class="input-group-text"
                                  v-if="getSchoolThreeLoading == true"
                                >
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else
                                  >School</span
                                >
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="form.sch_choice_three"
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sch in schoolThree"
                                  :key="sch.id"
                                  :value="sch.id"
                                >
                                  {{ sch.school_name }}
                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card card-body">
                    <div class="row">
                      <div class="col-sm-4">
                        <button class="btn btn-block btn-gray" type="reset">
                          Cancel
                        </button>
                      </div>
                      <div class="col-sm-4"></div>
                      <div class="col-sm-4">
                        <button class="btn btn-block btn-primary" type="submit">
                          Submit my Form
                        </button>
                      </div>
                    </div>
                  </div>
                </section>
              </form>
            </div>

            <div class="d-block text-center card-footer clearfix"></div>
          </div>
        </div>
        <b-modal
          id="change-school"
          size="lg"
          hide-footer
          title="Change Previously Attended School."
        >
          <ChangePrevSch
            :bece_id="application_id"
            @applicant-created="reloadPage"
            :my_modal="this.$bvModal"
          />
        </b-modal>
        <b-modal id="uploadDocument" hide-footer title="Upload document">
          <form action="" @submit.prevent="uploadData">
            <div class="card">
              <VueElementLoading
                :active="loading"
                spinner="line-scale"
                color="var(--primary)"
              />
              <div class="card-body">
                <div class="alert alert-info">
                  <p>
                    <strong>Important Information</strong> <br />
                    Please make sure the file you're uploading is in
                    <strong class="text-danger">".pdf"</strong> FILE FORMAT.
                  </p>
                </div>
                <div class="col-12 mb-3">
                  <div class="input-group">
                    <div class="input-group-append">
                      <span class="input-group-text"> Type </span>
                    </div>
                    <select
                      required
                      v-model="form.documentType"
                      name=""
                      id=""
                      class="form-control custom-select"
                    >
                      <option value="testimonial">Testimonial</option>
                      <option value="Last Academic Result">
                        Last Academic Result
                      </option>
                    </select>
                  </div>
                </div>
                <div class="col-12 mb-2">
                  <div class="input-group">
                    <div class="input-group-append">
                      <span class="input-group-text"> File </span>
                    </div>
                    <input
                      type="file"
                      @change="handleFile"
                      class="form-control"
                    />
                  </div>
                  <p v-if="flagFileError">
                    <small class="text-danger">
                      * Only PDF file format is allowed.
                    </small>
                  </p>
                </div>
              </div>
            </div>
            <div class="">
              <div class="d-block text-right card-footer col-md-12">
                <button
                  type="button"
                  class="mr-2 btn btn-link btn-sm"
                  @click="$bvModal.hide('uploadDocument')"
                >
                  Cancel
                </button>
                <button
                  :disabled="flagFileError"
                  type="submit"
                  class="btn btn-primary btn-sm"
                >
                  Upload
                </button>
              </div>
            </div>
          </form>
        </b-modal>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import createAcct from "./partials/create";
import ChangePrevSch from "./partials/ChangePrevSch";
import { ToggleButton } from "vue-js-toggle-button";
import VueElementLoading from "vue-element-loading";
import UploadPassport from "./partials/UploadPassport";
import {
  faAngleDown,
  faArrowLeft,
  faArrowRight,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faAngleDown, faArrowLeft, faArrowRight, faAngleUp, faTh);
export default {
  props: ["application_id", "data"],
  components: {
    PageTitle,
    createAcct,
    ToggleButton,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    UploadPassport,
    ChangePrevSch,
  },
  data: () => ({
    loading: false,
    getSchoolLoading: false,
    getSchoolTwoLoading: false,
    getSchoolThreeLoading: false,
    hideFormStatus: false,
    heading: "Screening Test Application",
    subheading: ".",
    icon: "pe-7s-plane icon-gradient bg-tempting-azure",
    form: {},
    stOrigin: "",
    physicalChallenges: [
      { name: "Deaf", value: "deaf" },
      { name: "Dumb", value: "dumb" },
      { name: "Blind", value: "blind" },
      { name: "Lame", value: "lame" },
      { name: "Others", value: "others" },
    ],
    selectedChallenges: [],
    prev_school_state: "",
    applicant: {},
    states: {},
    all_states: {},
    lgaLoading: false,
    lgaOrigin: {},
    prevSchoolLga: {},
    schoolLga1: "",
    schoolLga2: "",
    schoolLga3: "",
    ogunLgas: {},
    formTitle: "Passport",
    imgType: "image/x-png,image/gif,image/jpeg",
    fileName: "Select image",
    filetype: "",
    schoolOne: [],
    schoolTwo: [],
    schoolThree: [],
    flagFileError: false,
  }),
  layout: (h, page) => h(Main, [page]),
  methods: {
    getImgData(data) {
      this.form.image = data;
    },
    getApplicantDetails() {
      this.loading = true;
      axios
        .post(route("admission.client.ce.get_ce_form_applicant_details"), {
          id: this.application_id,
        })
        .then((res) => {
          this.heading = res.data.apptype_name.toUpperCase();
          this.form = res.data;
          if (this.form.learner_id) {
            this.hideFormStatus = true;
          }
          this.selectedChallenges = [];
          this.form.physical_challeng_details.forEach((element) => {
            this.selectedChallenges.push(element);
          });
          if (this.form.lga_id != null) {
            this.fetchLgaOrigin(this.form.lgas.state_id);
          }

          if (this.form.prev_sch_lga_id != null) {
            this.fetchPrevSchoolLga(this.form.prev_sch_lgas.state_id);
          }

          if (this.form.school_choice_one != null) {
            this.getSchoolChoiceOne(this.form.school_choice_one.state_lga_id);
          }

          if (this.form.school_choice_two != null) {
            this.getSchoolChoiceTwo(this.form.school_choice_two.state_lga_id);
          }

          if (this.form.school_choice_three != null) {
            this.getSchoolChoiceThree(
              this.form.school_choice_three.state_lga_id
            );
          }
        })
        .catch((err) => {
          // this.$swal("Error", "Network Issue.Pls try again ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    updateSettings(event) {
      this.form.physical_challeng = event.value;
    },

    fetchStates() {
      axios
        .get(route("api.states_without_ogun"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {});
    },
    fetchAllStates() {
      axios
        .get(route("api.states"))
        .then((res) => {
          this.all_states = res.data;
        })
        .catch((err) => {});
    },
    fetchLgaOrigin(state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/" + state_id)
        .then((res) => {
          this.lgaOrigin = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    fetchPrevSchoolLga(prev_school_state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/" + prev_school_state_id)
        .then((res) => {
          this.prevSchoolLga = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.lgaLoading = false;
        });
    },
    fetchOgunLga() {
      axios
        .get("/api/state/lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => {});
    },
    getSchoolChoiceOne(schoolLga1) {
      this.getSchoolLoading = true;
      axios
        .get(
          this.route("admission.client.ce.get_flagship_schools", {
            lga_id: schoolLga1,
          })
        )
        .then((res) => {
          this.schoolOne = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolLoading = false;
        });
    },
    getSchoolChoiceTwo(schoolLga2) {
      this.getSchoolTwoLoading = true;
      axios
        .get(
          this.route("admission.client.ce.get_flagship_schools", {
            lga_id: schoolLga2,
          })
        )
        .then((res) => {
          this.schoolTwo = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolTwoLoading = false;
        });
    },
    getSchoolChoiceThree(schoolLga3) {
      this.getSchoolThreeLoading = true;
      axios
        .get(
          this.route("admission.client.ce.get_flagship_schools", {
            lga_id: schoolLga3,
          })
        )
        .then((res) => {
          this.schoolThree = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolThreeLoading = false;
        });
    },
    submitApplication() {
      this.$swal({
        icon: "warning",
        title: "Submit Application",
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
          this.loading = true;
          this.form.physical_challeng_details = this.selectedChallenges;
          this.form.admYear = this.$page.props.active_session.session_name;
          axios
            .post(route("admission.client.ce.form.complete"), this.form)
            .then((res) => {
              if (res.status == 200) {
                toastr["success"](
                  res.data + " You will be redirct to the print form page",
                  "Success"
                );
                this.$inertia.visit("/admission/client/ce/printform", {
                  method: "get",
                  data: { id: this.application_id },
                  replace: false,
                  preserveState: false,
                  preserveScroll: false,
                  only: [],
                });
              }
              //this.getApplicantDetails();
            })
            .catch((err) => {
              if (err.response.status == 500)
                this.$swal("Error", "Unable to upload passport", "error");
              else this.$swal("Error", "Unable to submit form", "error");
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
    deleteFile(data) {
      this.$swal({
        icon: "warning",
        title: "Delete uploaded document",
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
          this.loading = true;
          let payload = {
            id: data.id,
            filename: data.file,
          };
          axios
            .post(this.route("admission.client.ce.remove-file-upload"), payload)
            .then((res) => {
              toastr.success("File removed sucessfully");
              this.getApplicantDetails();
            })
            .catch((err) => {
              this.$swal("Error", "Somthing went wrong", "error");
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
    reloadPage() {
      window.location.reload();
    },
    handleFile(e) {
      //console.log(e.target.files[0]);
      this.filename = "Selected File: " + e.target.files[0].name;
      this.form.fileUpload = e.target.files[0];
      if (this.form.fileUpload.type !== "application/pdf")
        this.flagFileError = true;
      else this.flagFileError = false;
    },
    uploadData() {
      let data = new FormData();
      data.append("file", this.form.fileUpload);
      data.append("application_id", this.form.id);
      data.append("name", this.form.documentType);
      // let payload = {
      //   application_id: this.form.id,
      //   file: this.form.fileUpload,
      //   name: this.form.documentType

      // }
      this.loading = true;
      axios
        .post(this.route("admission.client.ce.upload-document"), data)
        .then((res) => {
          this.loading = false;
          this.$bvModal.hide("uploadDocument");
          this.getApplicantDetails();
          toastr.success("File uploaded successfully");
        })
        .catch((er) => {
          this.loading = false;
          if (er.response.status == 405) {
            return toastr.error(err.response.data);
          }
          toastr.error("Something went wrong");
        })
        .finally(() => (this.loading = false));
    },
  },
  mounted() {
    this.fetchStates();
    this.fetchAllStates();
    this.getApplicantDetails();
    this.fetchOgunLga();
    // $(function () {
    //   $("#yearPicker").datetimepicker({
    //     format: "YYYY",
    //     viewMode: "years",
    //   });
    // });
  },
};
</script>

<style>
</style>
