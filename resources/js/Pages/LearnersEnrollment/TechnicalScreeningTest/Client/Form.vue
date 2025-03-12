<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <!-- <div class="col-md-12" v-if="my_payables && my_payables.length > 0">
          <div class="card">
            <div class="card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon fa fa-money mr-3 text-muted opacity-6">
                </i>
                Application Payables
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
                      @click="$bvModal.show('transaction-history')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>My Payments</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>

            <div class="card-body">
              <div class="alert alert-danger">
                <p>
                  To complete your application form, you are to complete the
                  following payments click the pay now button to procced. Should
                  you have issue with the payment use the
                  <font-awesome-icon icon="th" /> to access your payment history
                  for both transaction re-query and payment reciept.
                </p>
              </div>
              <div class="table-respnsive">
                <table class="table table-sm table-bordered table-hover">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Payment Description</th>
                      <th>Amount (NGN)</th>
                      <th>action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr
                      v-for="(payable, index) in my_payables && my_payables"
                      :key="index"
                    >
                      <td>{{ index + 1 }}</td>
                      <td>
                        {{ payable.payment_schedule.session.session_name }}
                        {{ payable.payment_schedule.payment_name.name }}
                      </td>
                      <td>{{ payable.payment_schedule.amount }}</td>
                      <td>
                        <button
                          class="btn btn-sm btn-primary"
                          v-if="payable.payment_schedule.amount === '500'"
                          @click="
                            setCurrent({ payable, applicant });
                            $bvModal.show('make-payment-widget');
                          "
                        >
                          Pay Now
                        </button>
                        <button
                          class="btn btn-sm btn-primary"
                          v-if="payable.payment_schedule.amount === '5000'"
                          :disabled="
                            check_platform_paid && check_platform_paid === null
                          "
                          @click="
                            setCurrent({ payable, applicant });
                            $bvModal.show('make-payment-widget');
                          "
                        >
                          Pay Now
                        </button>
                        <button
                          class="btn btn-sm btn-primary"
                          v-if="payable.payment_schedule.amount === '5000'"
                          :disabled="
                            payable.payment_schedule.amount === '5000' &&
                            check_platform_paid === null
                          "
                          @click="
                            setCurrent({ payable, applicant });
                            $bvModal.show('make-payment-widget');
                          "
                        >
                          Pay 5000 Naira Now
                        </button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div> -->
        <div class="col-sm-12">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Application Form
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
                      @click="$bvModal.show('transaction-history')"
                    >
                      <i
                        class="pe-7s-note icon-gradient bg-grow-early mr-2"
                      ></i>
                      <span>My Payments</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <VueElementLoading
                :active="loading"
                :text="loading_text"
                spinner="line-scale"
                color="var(--primary)"
              />
              <section>
                <h5>A. GENERAL INFROMATION</h5>
                <p>
                  Please note that this form is not a guarantee of admission
                  into any of the Ogun State Technical & Vocational Education
                  Board (OGSTVEB) but your eligibility for writing the technical
                  School screening test. Therefore ensure that you fill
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
              <form>
                <section>
                  <h5>B. CANDIDATE’S PERSONAL INFORMATION</h5>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Personal Information
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-sm-3">
                          <PassportElem
                            :formTitle="formTitle"
                            :imgType="imgType"
                            @imgData="getDataImg($event)"
                            :prev_img="this.applicant.user.image"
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
                                  v-model="form.user.lname"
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
                                  v-model="form.user.fname"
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
                                  v-model="form.user.mname"
                                  required
                                  :readonly="hideFormStatus"
                                />
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              ARE YOU PHYSICALLY CHALLENGED?
                              <toggle-button
                                v-model="form.user.physical_challeng"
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
                              <div v-if="form.user.physical_challeng == true">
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
                                  v-model="form.user.sex"
                                  :readonly="hideFormStatus"
                                  required
                                >
                                  <option value="">-- choose --</option>
                                  <option value="male">Male</option>
                                  <option value="female">Female</option>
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
                                  v-model="form.user.dob"
                                  required
                                  :readonly="hideFormStatus"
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
                                  class="form-control custom-select"
                                  v-model="form.user.stid"
                                  required
                                  @change="fetchLgaOrigin(form.user.stid)"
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
                                  v-model="form.user.lga_id"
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
                            <div class="col-sm-12 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text"
                                    >Residential Address</span
                                  >
                                </div>
                                <textarea
                                  type="text"
                                  class="form-control"
                                  v-model="form.user.address"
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
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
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
                              v-model="form.screening.p_full_name"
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
                              v-model="form.screening.p_phone"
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
                              v-model="form.screening.p_address"
                              required
                            ></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        SCHOOL ATTENDED
                      </div>
                    </div>
                    <div class="card-body">
                      <div
                        class="row"
                        v-if="
                          applicant.prev_sch_id && applicant.prev_sch_id > 0
                        "
                      >
                        <div class="col-sm-12 col-12 mb-3">
                          <div class="alert alert-info">
                            <div class="card">
                              <p class="p-3">PREVIOUS SCHOOL INFORMATION</p>
                              <table
                                class="table table-striped table-bordered p-3"
                              >
                                <tr>
                                  <td>School Name</td>
                                  <td>
                                    {{ applicant.prev_school.school_name }}
                                    {{ applicant.prev_school.school_code }}
                                  </td>
                                </tr>
                                <tr>
                                  <td>School Category</td>
                                  <td>
                                    {{ applicant.prev_school.school_category }}
                                  </td>
                                </tr>
                                <tr>
                                  <td>School Address</td>
                                  <td>{{ applicant.prev_school.address }}</td>
                                </tr>
                                <tr>
                                  <td>School State/LGA</td>
                                  <td>
                                    {{
                                      applicant.prev_school.lga &&
                                      applicant.prev_school.lga.state.stname +
                                        " State"
                                    }}
                                    /{{
                                      applicant.prev_school.lga &&
                                      applicant.prev_school.lga.lganame
                                    }}
                                  </td>
                                </tr>
                                <tr>
                                  <td>School Head</td>
                                  <td>
                                    {{ applicant.prev_school.school_head }}
                                  </td>
                                </tr>
                              </table>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="row" v-else>
                        <div class="col-md-12">
                          <div class="row">
                            <div class="col-md-8">
                              <h6>Your Previous School Information</h6>
                              <hr />
                              <div class="row">
                                <div class="col-sm-8 mb-3">
                                  <div class="input-group">
                                    <div class="input-group-prepend">
                                      <span class="input-group-text"
                                        >School Name</span
                                      >
                                    </div>
                                    <input
                                      type="text"
                                      class="form-control"
                                      v-model="form.prev_sch.name"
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
                                      v-model="form.prev_sch.category"
                                      required
                                    >
                                      <option value="">-- choose --</option>
                                      <option value="public">Public</option>
                                      <option value="aprivate">
                                        A.Private
                                      </option>
                                      <option value="uprivate">
                                        U.Private
                                      </option>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-sm-12 mb-3">
                                  <div class="input-group">
                                    <div class="input-group-prepend">
                                      <span class="input-group-text"
                                        >Address</span
                                      >
                                    </div>
                                    <textarea
                                      type="text"
                                      class="form-control"
                                      v-model="form.prev_sch.address"
                                      required
                                    ></textarea>
                                  </div>
                                </div>
                                <div class="col-sm-4 mb-3">
                                  <div class="input-group">
                                    <div class="input-group-prepend">
                                      <span class="input-group-text"
                                        >State</span
                                      >
                                    </div>
                                    <select
                                      class="form-control custom-select"
                                      v-model="form.prev_sch.state_id"
                                      @change="
                                        fetchPrevSchoolLga(
                                          form.prev_sch.state_id
                                        )
                                      "
                                      required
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
                                <div class="col-sm-4 mb-3">
                                  <div class="input-group">
                                    <div class="input-group-prepend">
                                      <span
                                        class="input-group-text"
                                        v-if="lgaLoading == true"
                                      >
                                        <i
                                          class="fa fa-spinner fa-pulse fa-1x"
                                        ></i>
                                      </span>
                                      <span class="input-group-text" v-else
                                        >LGA</span
                                      >
                                    </div>
                                    <select
                                      class="form-control custom-select"
                                      v-model="form.prev_sch.lga_id"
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
                                        >Year Admitted to Class</span
                                      >
                                    </div>
                                    <input
                                      type="number"
                                      class="form-control"
                                      v-mask="'####'"
                                      v-model="form.prev_sch.year_one"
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
                                      v-model="form.prev_sch.cur_class"
                                      required
                                    >
                                      <option value="">-- choose --</option>
                                      <option value="JSS 3">JSS 3</option>
                                      <option value="SSS 3">SSS 3</option>
                                    </select>
                                  </div>
                                </div>

                                <div class="col-sm-8 mb-3">
                                  <div class="input-group">
                                    <div class="input-group-prepend">
                                      <span class="input-group-text"
                                        >Name of Head Teacher</span
                                      >
                                    </div>
                                    <input
                                      type="text"
                                      class="form-control"
                                      v-model="form.prev_sch.head_teacher_name"
                                      required
                                    />
                                  </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                  <div
                                    class="input-group"
                                    style="align-items: stretch"
                                  >
                                    <div class="input-group-prepend">
                                      <span class="input-group-text long">
                                        What kind of organization runs the
                                        school that you are currently attending
                                        for the 2023/2024 school year?</span
                                      >
                                    </div>
                                    <select
                                      class="form-control custom-select"
                                      style="
                                        flex: 1;
                                        height: 90px;
                                        max-width: 300px;
                                      "
                                      v-model="form.tvet.org_kind"
                                    >
                                      <option value="">-- choose --</option>
                                      <option value="federal_govt">
                                        Federal Govt
                                      </option>
                                      <option value="state_govt">
                                        State Govt
                                      </option>
                                      <option value="local_govt">
                                        Local Govt
                                      </option>
                                      <option value="community">
                                        Community
                                      </option>
                                      <option value="religious_body">
                                        Religious Body
                                      </option>
                                      <option value="private">Private</option>
                                      <option value="ngo">NGO.</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                  <div
                                    class="input-group"
                                    style="align-items: stretch"
                                  >
                                    <div class="input-group-prepend">
                                      <span class="input-group-text long">
                                        By what means did you go to school
                                        during the 2023/2024 school year?</span
                                      >
                                    </div>
                                    <select
                                      class="form-control custom-select"
                                      style="
                                        flex: 1;
                                        height: 90px;
                                        max-width: 300px;
                                      "
                                      v-model="form.tvet.transport_mean"
                                    >
                                      <option value="">-- choose --</option>
                                      <option value="boarding">Boarding</option>
                                      <option value="walking">Walking</option>
                                      <option value="bus">Bus</option>
                                      <option value="train">Train</option>
                                      <option value="bicycle">Bicycle</option>
                                      <option value="motorcycle">
                                        Motorcycle
                                      </option>
                                      <option value="car">Car</option>
                                      <option value="tricycle">Tricycle</option>
                                      <option value="other">Other</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                  <div
                                    class="input-group"
                                    style="align-items: stretch"
                                  >
                                    <div class="input-group-prepend">
                                      <span class="input-group-text long">
                                        If not boarding, how much time did it
                                        take you to get to school? (In
                                        Minutes)?</span
                                      >
                                    </div>
                                    <select
                                      class="form-control custom-select"
                                      v-model="
                                        form.tvet.commute_time_not_boarding
                                      "
                                      style="
                                        flex: 1;
                                        height: 90px;
                                        max-width: 300px;
                                      "
                                    >
                                      <option value="">-- choose --</option>
                                      <option value="<15_mins">
                                        Less than 15 mins
                                      </option>
                                      <option value="16_30_mins">
                                        16 – 30 mins
                                      </option>
                                      <option value="31_45_mins">
                                        30 – 45 mins
                                      </option>
                                      <option value="46_60_mins">
                                        45 – 60 mins
                                      </option>
                                      <option value=">60_mins">
                                        More than 60 mins
                                      </option>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-md-6 col-sm-12 mb-3">
                                  <div
                                    class="input-group"
                                    style="align-items: stretch"
                                  >
                                    <div class="input-group-prepend">
                                      <span class="input-group-text long">
                                        Did you have a scholarship during the
                                        2023/2024 school year?</span
                                      >
                                    </div>
                                    <select
                                      class="form-control custom-select"
                                      v-model="form.tvet.had_scholarship"
                                      style="
                                        flex: 1;
                                        height: 90px;
                                        max-width: 300px;
                                      "
                                    >
                                      <option value="">-- choose --</option>
                                      <option value="yes">Yes</option>
                                      <option value="no">No</option>
                                    </select>
                                  </div>
                                </div>
                                <div class="col-md-6 col-sm-12 mb-3">
                                  <div
                                    class="input-group"
                                    style="align-items: stretch"
                                  >
                                    <div class="input-group-prepend">
                                      <span class="input-group-text long"
                                        >If yes, how many years did the
                                        scholarship cover? Specify</span
                                      >
                                    </div>
                                    <input
                                      type="number"
                                      class="form-control"
                                      v-model="form.tvet.scholarship_year"
                                      style="
                                        flex: 1;
                                        height: 90px;
                                        max-width: 300px;
                                      "
                                      v-mask="'####'"
                                    />
                                  </div>
                                </div>
                                <div class="col-md-6 col-sm-12 mb-3">
                                  <div
                                    class="input-group"
                                    style="align-items: stretch"
                                  >
                                    <div class="input-group-prepend">
                                      <span class="input-group-text long">
                                        Did you ever repeat any class during
                                        Primary, Junior Secondary, or Senior
                                        Secondary?</span
                                      >
                                    </div>
                                    <select
                                      class="form-control custom-select"
                                      style="
                                        flex: 1;
                                        height: 90px;
                                        max-width: 300px;
                                      "
                                      v-model="form.tvet.repeated_class"
                                    >
                                      <option value="">-- choose --</option>
                                      <option value="yes">Yes</option>
                                      <option value="no">No</option>
                                    </select>
                                  </div>
                                </div>
                              </div>
                            </div>
                            <div class="col-md-4">
                              <h6>Upload Last Report Card</h6>
                              <hr />
                              <PassportElem
                                :formTitle="'Last Result JPEG'"
                                :imgType="imgType"
                                :type="'file'"
                                @imgData="getDataResultImg($event)"
                                :prev_img="applicant.prev_sch_report_card"
                              />
                            </div>
                            <div class="col-md-12">
                              <div class="float-right">
                                <button
                                  class="btn btn-lg btn-primary"
                                  type="button"
                                  @click.prevent="submitApplication"
                                >
                                  Save
                                </button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div
                        class="row"
                        v-if="
                          applicant.prev_sch_id && applicant.prev_sch_id > 0
                        "
                      >
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                What kind of organization runs the school that
                                you are currently attending for the 2023/2024
                                school year?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.org_kind"
                            >
                              <option value="">-- choose --</option>
                              <option value="federal_govt">Federal Govt</option>
                              <option value="state_govt">State Govt</option>
                              <option value="local_govt">Local Govt</option>
                              <option value="community">Community</option>
                              <option value="religious_body">
                                Religious Body
                              </option>
                              <option value="private">Private</option>
                              <option value="ngo">NGO.</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                By what means did you go to school during the
                                2023/2024 school year?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.transport_mean"
                            >
                              <option value="">-- choose --</option>
                              <option value="boarding">Boarding</option>
                              <option value="walking">Walking</option>
                              <option value="bus">Bus</option>
                              <option value="train">Train</option>
                              <option value="bicycle">Bicycle</option>
                              <option value="motorcycle">Motorcycle</option>
                              <option value="car">Car</option>
                              <option value="tricycle">Tricycle</option>
                              <option value="other">Other</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                If not boarding, how much time did it take you
                                to get to school? (In Minutes)?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.commute_time_not_boarding"
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="<15_mins">
                                Less than 15 mins
                              </option>
                              <option value="16_30_mins">16 – 30 mins</option>
                              <option value="31_45_mins">30 – 45 mins</option>
                              <option value="46_60_mins">45 – 60 mins</option>
                              <option value=">60_mins">
                                More than 60 mins
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Did you have a scholarship during the 2023/2024
                                school year?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.had_scholarship"
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >If yes, how many years did the scholarship
                                cover? Specify</span
                              >
                            </div>
                            <input
                              type="number"
                              class="form-control"
                              v-model="form.tvet.scholarship_year"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-mask="'####'"
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Did you ever repeat any class during Primary,
                                Junior Secondary, or Senior Secondary?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.repeated_class"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-2">
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-12">
                          <h5 class="text-info font-weight-bold">
                            Note: Scholarship is available for girls who select
                            technical trades like Mechanical, Electrical,
                            Fabrication and Welding, Furniture making, AC and
                            Refrigerator Maintenance etc.
                          </h5>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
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
                        Pls choose the choice of school and subject of choice
                        you want to enrol your ward to.<br />
                        <b style="color: red"
                          >Please note that your 1st choice of school will
                          automatically serve as your Examination Centre.
                        </b>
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
                                class="form-control custom-select"
                                v-model="form.school_choice1.lga_id"
                                @change="
                                  getSchoolChoiceOne(form.school_choice1.lga_id)
                                "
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
                            </div>
                          </div>

                          <div class="col-sm-4 mb-3">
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
                                v-model="form.school_choice1.school_id"
                                required
                                @change="
                                  getSchoolSubject(
                                    form.school_choice1.school_id
                                  )
                                "
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sch in schoolOne"
                                  :key="sch.id"
                                  :value="sch.id"
                                >
                                  {{ sch.school_name }} (
                                  {{ sch.school_code }} )
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span
                                  class="input-group-text"
                                  v-if="school_subject_loading == true"
                                >
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else
                                  >Trade</span
                                >
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="
                                  form.school_choice1.technical_subject_map_id
                                "
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sub in subjects"
                                  :key="sub.subject_id"
                                  :value="sub.subject_id"
                                >
                                  {{ sub.subject_name }} (
                                  {{ sub.subject_code }} )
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
                                class="form-control custom-select"
                                v-model="form.school_choice2.lga_id"
                                @change="
                                  getSchoolChoiceTwo(form.school_choice2.lga_id)
                                "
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
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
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
                                v-model="form.school_choice2.school_id"
                                required
                                @change="
                                  getSchoolSubject2(
                                    form.school_choice2.school_id
                                  )
                                "
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sch in schoolTwo"
                                  :key="sch.id"
                                  :value="sch.id"
                                >
                                  {{ sch.school_name }} (
                                  {{ sch.school_code }} )
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span
                                  class="input-group-text"
                                  v-if="school_subject_loading2 == true"
                                >
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else
                                  >Trade</span
                                >
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="
                                  form.school_choice2.technical_subject_map_id2
                                "
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sub in subjects2"
                                  :key="sub.subject_id"
                                  :value="sub.subject_id"
                                >
                                  {{ sub.subject_name }} (
                                  {{ sub.subject_code }} )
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
                                class="form-control custom-select"
                                v-model="form.school_choice3.lga_id"
                                @change="
                                  getSchoolChoiceThree(
                                    form.school_choice3.lga_id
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
                          <div class="col-sm-4 mb-3">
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
                                v-model="form.school_choice3.school_id"
                                required
                                @change="
                                  getSchoolSubject3(
                                    form.school_choice3.school_id
                                  )
                                "
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sch in schoolThree"
                                  :key="sch.id"
                                  :value="sch.id"
                                >
                                  {{ sch.school_name }} (
                                  {{ sch.school_code }} )
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span
                                  class="input-group-text"
                                  v-if="school_subject_loading3 == true"
                                >
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else
                                  >Trade</span
                                >
                              </div>
                              <select
                                class="form-control custom-select"
                                v-model="
                                  form.school_choice3.technical_subject_map_id3
                                "
                                required
                              >
                                <option value="">-- choose --</option>
                                <option
                                  v-for="sub in subjects3"
                                  :key="sub.subject_id"
                                  :value="sub.subject_id"
                                >
                                  {{ sub.subject_name }} (
                                  {{ sub.subject_code }} )
                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Reference Information
                        <span class="text-info fs-6"
                          >Note: Please provide information of an adult who is
                          close to you and supports your application and consent
                          for the baseline.</span
                        >
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">First Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="form.tvet.support_first_name"
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Last Name</span>
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="form.tvet.support_last_name"
                            />
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Phone No.</span>
                            </div>
                            <input
                              type="number"
                              class="form-control"
                              v-model="form.tvet.support_phone_number"
                              v-mask="'###########'"
                            />
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Address</span>
                            </div>
                            <textarea
                              type="text"
                              class="form-control"
                              v-model="form.tvet.support_address"
                              required
                            ></textarea>
                          </div>
                        </div>
                      </div>
                      <div class="row mt-3">
                        <div class="col-md-12">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        <b>PART B:</b>
                        <span class="text-info fs-6"
                          >Optional – Applicants can choose to complete this
                          section or not. However, we encourage all candidates
                          to complete this section as well.</span
                        >
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row mb-3">
                        <div class="col-md-6 col-sm-12 col-12 alert alert-info">
                          <h5><b>Consent Form</b></h5>
                          <div class="consent-card p-3">
                            <p>
                              As an applicant for the program we need to ask you
                              a few additional questions related to your
                              socioeconomic background, this is to enhance the
                              progress of the program. It takes about 10 minutes
                              to complete these questions and you can choose to
                              skip any question you are uncomfortable with. We
                              require you get consent from your parent/guardian
                              to collect this baseline data from you.
                            </p>
                            <p style="text-indent: 10px">
                              I agree that the following information, including
                              personal data and assessment results, can be
                              collected and used for program administration and
                              research purposes. By clicking accept, you confirm
                              you have read and understood the above information
                              and your parent/guardian have agreed to allow you
                              participate in the data collection for the OgSTEP
                              TVET program.
                            </p>
                          </div>
                          <div class="d-flex mt-3 mb-2">
                            <div class="pt-2">
                              <input
                                type="checkbox"
                                v-model="form.tvet.support_attestation"
                                value="1"
                                id="support_attestation"
                              />
                            </div>
                            <div>
                              <label
                                class="text-info ml-2"
                                for="support_attestation"
                              >
                                I have gone through the form and hereby give
                                consent to the usage of my data for the Ogun
                                TVET application Parent/Guradian Name Applicant
                                Name Relationship to Applicant
                              </label>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 col-12">
                          <div>
                            <hr />
                          </div>
                          <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Parent/Guradian Name</span
                              >
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="form.tvet.guardian_name"
                            />
                          </div>
                          <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Applicant Name</span
                              >
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="form.tvet.applicant_name"
                            />
                          </div>
                          <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Relationship to Applicant</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.gurdian_relationship"
                            >
                              <option value="">-- choose --</option>
                              <option value="father">Father</option>
                              <option value="mother">Mother</option>
                              <option value="others">Others</option>
                            </select>
                          </div>
                          <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Phone No.</span>
                            </div>
                            <input
                              type="number"
                              class="form-control"
                              v-mask="'###########'"
                              v-model="form.tvet.gurdian_phone_no"
                            />
                          </div>
                          <div class="row">
                            <div class="col-md-6"></div>
                            <div class="col-md-6 mt-2 mb-0">
                              <Signature
                                :formTitle="'Guardian Signature'"
                                :imgType="imgType"
                                :type="'file'"
                                @imgData="getGuardianSignature($event)"
                                :prev_img="form.tvet.guardian_signature"
                                :imgStyle="{
                                  maxWidth: '20%',
                                  maxHeight: '20%',
                                }"
                              />
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="row mt-2">
                        <div class="col-md-12">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Baseline Data Collection
                        <span class="text-info fs-6"
                          >Information on Applicants</span
                        >
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">
                                Age at your last birthday</span
                              >
                            </div>
                            <input
                              type="number"
                              class="form-control"
                              v-model="form.tvet.age_at_last_birthday"
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Marital Status</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.marital_status"
                            >
                              <option value="">-- choose --</option>
                              <option value="never_married">
                                Never Married
                              </option>
                              <option value="married">Married</option>
                              <option value="widowed">Widowed</option>
                              <option value="separated">Separated</option>
                              <option value="no_answer">No Answer</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Do you have Children</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.has_children"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >If Yes, How many</span
                              >
                            </div>
                            <input
                              type="number"
                              class="form-control"
                              v-model="form.tvet.child_count"
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">
                                How many Sisters do you have</span
                              >
                            </div>
                            <input
                              type="number"
                              class="form-control"
                              v-model="form.tvet.sister_count"
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">
                                How many brothers do you have</span
                              >
                            </div>
                            <input
                              type="number"
                              class="form-control"
                              v-model="form.tvet.brother_count"
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Religion</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.religion"
                            >
                              <option value="">-- choose --</option>
                              <option value="catholic">Catholic</option>
                              <option value="other_christian">
                                Other Christian
                              </option>
                              <option value="islam">Islam</option>
                              <option value="traditional">Traditional</option>
                              <option value="others">others</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Ethnic Group</span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.ethnic"
                            >
                              <option value="">-- choose --</option>
                              <option value="igbo">Igbo</option>
                              <option value="yoruba">Yoruba</option>
                              <option value="hausa">Hausa</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-12 mt-3 mb-2">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Physical Challenge
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Do you have difficulty in speaking?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.speaking_difficulty"
                            >
                              <option value="">-- choose --</option>
                              <option value="no_difficulty">
                                No Difficulty
                              </option>
                              <option value="some_difficulty">
                                Some Difficulty
                              </option>
                              <option value="a_lot">A lot of difficulty</option>
                              <option value="cannot">Cannot do at all</option>
                              <option value="dont_know">Don’t know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Do you have difficulty seeing, even if wearing
                                glasses?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.seeing_difficulty"
                            >
                              <option value="">-- choose --</option>
                              <option value="no_difficulty">
                                No Difficulty
                              </option>
                              <option value="some_difficulty">
                                Some Difficulty
                              </option>
                              <option value="a_lot">A lot of difficulty</option>
                              <option value="cannot">Cannot do at all</option>
                              <option value="dont_know">Don’t know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Do you have difficulty hearing, even if using a
                                hearing aid?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.hearing_difficulty"
                            >
                              <option value="">-- choose --</option>
                              <option value="no_difficulty">
                                No Difficulty
                              </option>
                              <option value="some_difficulty">
                                Some Difficulty
                              </option>
                              <option value="a_lot">A lot of difficulty</option>
                              <option value="cannot">Cannot do at all</option>
                              <option value="dont_know">Don’t know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Do you have difficulty walking or climbing
                                steps?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.walking_difficulty"
                            >
                              <option value="">-- choose --</option>
                              <option value="no_difficulty">
                                No Difficulty
                              </option>
                              <option value="some_difficulty">
                                Some Difficulty
                              </option>
                              <option value="a_lot">A lot of difficulty</option>
                              <option value="cannot">Cannot do at all</option>
                              <option value="dont_know">Don’t know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Do you have difficulty remembring or
                                concentrating?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.remembering_difficulty"
                            >
                              <option value="">-- choose --</option>
                              <option value="no_difficulty">
                                No Difficulty
                              </option>
                              <option value="some_difficulty">
                                Some Difficulty
                              </option>
                              <option value="a_lot">A lot of difficulty</option>
                              <option value="cannot">Cannot do at all</option>
                              <option value="dont_know">Don’t know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >Other physical challenges, please specify</span
                              >
                            </div>
                            <input
                              type="text"
                              class="form-control"
                              v-model="form.tvet.other_physical_difficulty"
                            />
                          </div>
                        </div>

                        <div class="col-md-12">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!--  -->
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        How often are you allowed to do the following activities
                        alone without an adult present?
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Go to after school activities (like sports
                                clubs)?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.after_school_activity"
                            >
                              <option value="">-- choose --</option>
                              <option value="never">Never/rarely</option>
                              <option value="sometimes">Sometimes</option>
                              <option value="often">Often</option>
                              <option value="dont_know">Don't know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Go to a party with boys and girls?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.party_with_peers"
                            >
                              <option value="">-- choose --</option>
                              <option value="never">Never/rarely</option>
                              <option value="sometimes">Sometimes</option>
                              <option value="often">Often</option>
                              <option value="dont_know">Don't know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Meet with friends after school ??</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.meet_friends"
                            >
                              <option value="">-- choose --</option>
                              <option value="never">Never/rarely</option>
                              <option value="sometimes">Sometimes</option>
                              <option value="often">Often</option>
                              <option value="dont_know">Don't know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Go to community center/movies/youth
                                center?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.community_center"
                            >
                              <option value="">-- choose --</option>
                              <option value="never">Never/rarely</option>
                              <option value="sometimes">Sometimes</option>
                              <option value="often">Often</option>
                              <option value="dont_know">Don't know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Go to church/mosque/temple or religious
                                center?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.religious_center"
                            >
                              <option value="">-- choose --</option>
                              <option value="never">Never/rarely</option>
                              <option value="sometimes">Sometimes</option>
                              <option value="often">Often</option>
                              <option value="dont_know">Don't know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Visit a friend of the opposite sex?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.visit_opposite_sex"
                            >
                              <option value="">-- choose --</option>
                              <option value="never">Never/rarely</option>
                              <option value="sometimes">Sometimes</option>
                              <option value="often">Often</option>
                              <option value="dont_know">Don't know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Please indicate the degree to which you agree with each
                        of the following statements?
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                I set short-term goals for myself. (Some
                                examples of short-term goals include completing
                                this school term and planning out what to do
                                during the next school holiday.)</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.short_term_goal"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                I set long-term goals for myself. (Some examples
                                of long-term goals are finishing your education
                                or choosing a career path)</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.long_term_goal"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >I make plans to help me achieve my goals</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.plan_for_goal"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >I feel proud when I achieve my goals</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.proud_of_goal"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >I am able to prioritize multiple goals</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.prioritize_goal"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Setting goals for myself is good for my
                                success</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.goal_good_for_success"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Setting goals for myself is good for my
                                family's success</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.goal_good_for_family"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                When you are about 25 years old or older, what
                                job would you like to be doing?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.job_at_25"
                            >
                              <option value="">-- choose --</option>
                              <option value="farming">
                                Run own or join family farming
                              </option>
                              <option value="business">
                                Run own or family business
                              </option>
                              <option value="professional">
                                Professional such as teacher/doctor
                              </option>
                              <option value="armed_forces">
                                Join armed forces
                              </option>
                              <option value="govt_job">Government job</option>
                              <option value="private_sector">
                                Private sector job
                              </option>
                              <option value="no_work">
                                Do not want to work outside home
                              </option>
                              <option value="others">Others</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Given your current situation do you expect you
                                will be able to get that kind of job?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.expect_job"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Imagine you had no constraints and could study
                                for as long as you liked, or go back to school
                                if you have already left. What level of formal
                                education would you like to complete?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.desired_education"
                            >
                              <option value="">-- choose --</option>
                              <option value="none">None</option>
                              <option value="primary">Primary school</option>
                              <option value="junior_secondary">
                                Junior secondary school
                              </option>
                              <option value="senior_secondary">
                                Senior secondary school
                              </option>
                              <option value="technical_college">
                                Technical colleges
                              </option>
                              <option value="NCE">
                                College of Education – NCE
                              </option>
                              <option value="ND_HND">
                                Polytechnics – ND/HND
                              </option>
                              <option value="bachelor">
                                University - bachelor's degree
                              </option>
                              <option value="master">
                                University - master's degree
                              </option>
                              <option value="doctorate">
                                University - doctor's degree
                              </option>
                              <option value="professional">
                                Professional school
                              </option>
                              <option value="dont_know">Don't know</option>
                              <option value="no_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Given your current situation do you expect you
                                will reach that level of education?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.expect_education"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                              <option value="dont_know">Dont Know</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!-- 0 -->
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Please indicate the degree to which you agree with each
                        of the following statements?
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Only men should work for pay</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.men_work_for_pay"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Girls are as smart as boys.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.girls_as_smart_as_boys"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >A mother should tolerate violence from the
                                father in order to keep the family together.
                              </span>
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.mother_tolerate_violence"
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >More encouragement in a family should be given
                                to sons than daughters to go to university</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.encourage_boys_university"
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >It is all right for a girl to want to o play
                                sports like football.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.girl_sports"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >It is more important for boys than girls to
                                perform well in school.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.boys_school_performance"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >It is acceptable for a woman to disagree with
                                her husband.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.women_disagree_with_husband"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Boys are better leaders than girls.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.boys_better_leaders"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                If the father and mother both work, fathers
                                should share in cooking and cleaning.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.father_share_housework"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-12">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!--  -->
                  <!-- 1 -->
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Please read a couple of statements and indicate to what
                        extend do you agree or disagree with the statements
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Whenever something goes wrong, I search for a
                                solution immediately.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.solve_problems_immediately"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Whenever there is a chance to get actively
                                involved, I take it.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.get_involved"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >I take action immediately even when others
                                don’t.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.take_action"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >I am quick to take advantage of opportunities
                                to reach my goals.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.reach_goal_quickly"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >I am particularly good at making my ideas a
                                reality.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.make_ideas_reality"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >I seek opportunities to learn more.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 40px; max-width: 188px"
                              v-model="form.tvet.seek_learning"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >I am constantly trying to improve myself by
                                learning new skills.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="form.tvet.improve_skills"
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                I look for opportunities to improve myself
                                personally and professionally.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.improve_personal_professional"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                If I get feedback on ways I can improve, I
                                immediately try to do better.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.respond_to_feedback"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                I watch people who are successful at work and
                                try to adopt their approaches.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.learn_from_successful"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-12">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!--  -->
                  <!-- 2 -->
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Please read a couple of statements and indicate to what
                        extend do you agree or disagree with the statements
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                When I disagree with someone, I try to manage my
                                anger so I do not make the situation
                                worse.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.manage_anger"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                When I disagree with someone, I am able to give
                                up some things I want to solve our
                                disagreement.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.compromise_disagreements"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Even when I disagree with someone, I still
                                listen to them share their thoughts and
                                views</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.listen_views"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >When I disagree with someone, I think about the
                                long-termconsequence of my actions on the
                                relationship before I do anything.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.think_consequences"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >When I disagree with someone, I can come up
                                with as many possible solutions to solve our
                                problems.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.solve_disagreements"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >When I disagree with someone, I can find
                                solutions to the problem that help both me and
                                the other person.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.find_solutions"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >When I am in a disagreement with someone, I
                                problem-solve to ensure we have a resolution
                                that satisfies everyone</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.problem_solving"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                When I am in a disagreement with someone, I can
                                find solutions that improve the relationship for
                                the future.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.relationship_improvement"
                            >
                              <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div>
                        <!-- <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                If I get feedback on ways I can improve, I
                                immediately try to do better.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.relationship_improvement"

                            >
                            <option value="">-- choose --</option>
                              <option value="strongly_disagree">
                                Strongly disagree
                              </option>
                              <option value="disagree">Disagree</option>
                              <option value="neutral">
                                Neither agree or disagree
                              </option>
                              <option value="agree">Agree</option>
                              <option value="strongly_agree">
                                Strongly agree
                              </option>
                            </select>
                          </div>
                        </div> -->
                        <!-- <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                I watch people who are successful at work and
                                try to adopt their approaches.</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value=""></option>
                              <option></option>
                            </select>
                          </div>
                        </div> -->

                        <div class="col-md-12">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!--  -->
                  <!-- 3 -->
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Family Background
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 col-sm-12 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Do you live with your biological parents?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px"
                              v-model="form.tvet.live_with_biological_parent"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Does your biological father live in your
                                household?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="
                                form.tvet.biological_father_live_in_household
                              "
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text"
                                >If no, Is your biological father alive?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.biological_father_alive"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >What was the highest educational level
                                completed by your biological father?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="
                                form.tvet.educational_level_biological_father
                              "
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="none">None</option>
                              <option value="incomplete_primary">
                                Incomplete pry
                              </option>
                              <option value="completed_primary">
                                Completed pry
                              </option>
                              <option value="incomplete_jss">
                                Incomplete JSS
                              </option>
                              <option value="completed_jss3">
                                Competed JSS3
                              </option>
                              <option value="incomplete_sss">
                                Incomplete SSS
                              </option>
                              <option value="completed_sss3">
                                Completed SSS3
                              </option>
                              <option value="lower_6th_form">Lower 6</option>
                              <option value="upper_6th_form">Upper 6</option>
                              <option value="teacher_training">
                                Teacher training
                              </option>
                              <option value="technical_colleges">
                                Technical colleges
                              </option>
                              <option value="modern_school">
                                Modern school
                              </option>
                              <option value="nce">NCE</option>
                              <option value="polytechnic_professional">
                                Poly/prof
                              </option>
                              <option value="1st_degree">1st degree</option>
                              <option value="higher_degree">
                                Higher degree
                              </option>
                              <option value="quranic">Quaranic</option>
                              <option value="integrated_quranic">
                                Integrated Quaranic
                              </option>
                              <option value="adult_education">
                                Adult Education
                              </option>
                              <option value="dont_know">Don’t know</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >What was the industry of occupation of your
                                biological father?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.industry_of_occupation_father"
                            >
                              <option value="">-- choose --</option>
                              <option value="agriculture">Agriculture</option>
                              <option value="mining">Mining</option>
                              <option value="manufacturing">
                                Manufacturing
                              </option>
                              <option value="professional_scientific">
                                Professional, Scientific
                              </option>
                              <option value="technical">
                                Technical Activities
                              </option>
                              <option value="electricity">Electricity</option>
                              <option value="construction">Construction</option>
                              <option value="transportation">
                                Transportation
                              </option>
                              <option value="buying_selling">
                                Buying And Selling
                              </option>
                              <option value="financial_services">
                                Financial Services
                              </option>
                              <option value="personal_services">
                                Personal Services
                              </option>
                              <option value="financial_services">
                                Financial Services
                              </option>
                              <option value="education">Education</option>
                              <option value="health">Health</option>
                              <option value="public_administration">
                                Public Administration
                              </option>
                              <option value="other">
                                Public Administration
                              </option>
                              <option value="never_worked">Never Worked</option>
                              <option value="dont_know">Don’t Know</option>
                              <option value="dont_want_to_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Does your biological mother live in your
                                household?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="
                                form.tvet.biological_mother_live_in_household
                              "
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long"
                                >Is your biological mother alive?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.biological_mother_alive"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                What was the highest educational level completed
                                by your biological mother?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="
                                form.tvet.educational_level_biological_mother
                              "
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="none">None</option>
                              <option value="incomplete_primary">
                                Incomplete pry
                              </option>
                              <option value="completed_primary">
                                Completed pry
                              </option>
                              <option value="incomplete_jss">
                                Incomplete JSS
                              </option>
                              <option value="completed_jss3">
                                Competed JSS3
                              </option>
                              <option value="incomplete_sss">
                                Incomplete SSS
                              </option>
                              <option value="completed_sss3">
                                Completed SSS3
                              </option>
                              <option value="lower_6th_form">Lower 6</option>
                              <option value="upper_6th_form">Upper 6</option>
                              <option value="teacher_training">
                                Teacher training
                              </option>
                              <option value="technical_colleges">
                                Technical colleges
                              </option>
                              <option value="modern_school">
                                Modern school
                              </option>
                              <option value="nce">NCE</option>
                              <option value="polytechnic_professional">
                                Poly/prof
                              </option>
                              <option value="1st_degree">1st degree</option>
                              <option value="higher_degree">
                                Higher degree
                              </option>
                              <option value="quranic">Quaranic</option>
                              <option value="integrated_quranic">
                                Integrated Quaranic
                              </option>
                              <option value="adult_education">
                                Adult Education
                              </option>
                              <option value="dont_know">Don’t know</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                What is/was the industry of occupation of your
                                biological mother?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.industry_of_occupation_mother"
                            >
                              <option value="">-- choose --</option>
                              <option value="agriculture">Agriculture</option>
                              <option value="mining">Mining</option>
                              <option value="manufacturing">
                                Manufacturing
                              </option>
                              <option value="professional_scientific">
                                Professional, Scientific
                              </option>
                              <option value="technical">
                                Technical Activities
                              </option>
                              <option value="electricity">Electricity</option>
                              <option value="construction">Construction</option>
                              <option value="transportation">
                                Transportation
                              </option>
                              <option value="buying_selling">
                                Buying And Selling
                              </option>
                              <option value="financial_services">
                                Financial Services
                              </option>
                              <option value="personal_services">
                                Personal Services
                              </option>
                              <option value="financial_services">
                                Financial Services
                              </option>
                              <option value="education">Education</option>
                              <option value="health">Health</option>
                              <option value="public_administration">
                                Public Administration
                              </option>
                              <option value="other">
                                Public Administration
                              </option>
                              <option value="never_worked">Never Worked</option>
                              <option value="dont_know">Don’t Know</option>
                              <option value="dont_want_to_answer">
                                Don’t want to answer
                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Do you have access to a mobile phone?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.access_to_a_mobile_phone"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                If you wanted to make a phone call, whose mobile
                                phone would you use?</span
                              >
                            </div>

                            <input
                              style="flex: 1; height: 90px; max-width: 300px"
                              type="text"
                              class="form-control"
                              v-model="form.tvet.phone_to_use"
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Do you have access to the internet?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.access_to_internet"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                If you wanted to use the internet, how would you
                                access it?</span
                              >
                            </div>
                            <input
                              style="flex: 1; height: 90px; max-width: 300px"
                              type="text"
                              class="form-control"
                              v-model="form.tvet.how_access_to_internet"
                            />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group" style="align-items: stretch">
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                Do you have a bank account or mobile wallet in
                                your name?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              style="flex: 1; height: 90px; max-width: 300px"
                              v-model="form.tvet.bank_account_in_your_name"
                            >
                              <option value="">-- choose --</option>
                              <option value="yes">Yes</option>
                              <option value="no">No</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-12 mt-3 mb-4 border-top">
                          <h4 class="text-left mt-3 mb-3">
                            Additional Information
                          </h4>
                          <div
                            class="input-group mt-3 mb-2"
                            style="align-items: stretch"
                          >
                            <div class="input-group-prepend">
                              <span class="input-group-text long">
                                How did you hear about OgSTEP TVET Scholarship
                                ?</span
                              >
                            </div>
                            <select
                              class="form-control custom-select"
                              v-model="
                                form.tvet.hear_about_ogstep_tvet_scholarship
                              "
                              style="flex: 1; height: 90px; max-width: 300px"
                            >
                              <option value="">-- choose --</option>
                              <option value="school">School</option>
                              <option value="community_outreach">
                                Community Outreach
                              </option>
                              <option value="billboard">Billboard</option>
                              <option value="social_media">Social Media</option>
                              <option value="friends_family">
                                Friends/Family
                              </option>
                              <option value="others">Others</option>
                            </select>
                          </div>
                        </div>

                        <div class="col-md-12">
                          <div class="float-right">
                            <button
                              class="btn btn-lg btn-primary"
                              type="button"
                              @click.prevent="submitApplication"
                            >
                              Save
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <!--  -->
                  <!-- 4 -->
                  <div class="card mb-2">
                    <div class="card-header">
                      <div
                        class="card-header-title font-size-lg text-capitalize font-weight-normal"
                      >
                        <i
                          class="header-icon lnr-dice mr-3 text-muted opacity-6"
                        >
                        </i>
                        Decalration
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6">
                          <div class="border p-3">
                            <div class="d-flex mt-3">
                              <div class="pt-2">
                                <input
                                  type="checkbox"
                                  v-model="form.tvet.attestation"
                                  value="true"
                                  id="attestation"
                                />
                              </div>
                              <div>
                                <label class="text-info ml-2" for="attestation">
                                  I declare that all the information supplied
                                  are correct and if otherwise, my request for
                                  admission should be disapproved.
                                </label>
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="col-md-6">
                          <Signature
                            :formTitle="'Signature'"
                            :imgType="imgType"
                            :type="'file'"
                            @imgData="getSignature($event)"
                            :prev_img="form.tvet.signature"
                            :imgStyle="{
                              maxWidth: '10%',
                              maxHeight: '10%',
                            }"
                          />
                          <!-- <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <span
                                class="input-group-text"
                                id="inputGroupFileAddon01"
                                >Signature</span
                              >
                            </div>
                            <div class="custom-file">
                              <input
                                type="file"
                                class="custom-file-input"
                                id="inputGroupFile01"
                                aria-describedby="inputGroupFileAddon01"
                              />
                              <label
                                class="custom-file-label"
                                for="inputGroupFile01"
                                >Select an Image</label
                              >
                            </div>
                          </div> -->
                        </div>
                      </div>
                    </div>
                  </div>
                  <!--  -->
                  <div class="card card-body">
                    <div class="row">
                      <div class="col-sm-4">
                        <button class="btn btn-block btn-gray" type="reset">
                          Cancel
                        </button>
                      </div>
                      <div class="col-sm-4"></div>
                      <div class="col-sm-4">
                        <button
                          class="btn btn-block btn-primary"
                          type="button"
                          @click.prevent="submitApplication"
                        >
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
        <!-- v-if="my_payables && my_payables.length == 0" -->
      </div>
    </transition>
    <b-modal
      id="make-payment-widget"
      hide-footer
      size="md"
      title="Make Payment"
    >
      <MakePayment
        :payment_schedule="selected_payable"
        :my_modal="this.$bvModal"
      />
    </b-modal>

    <b-modal
      id="transaction-history"
      size="xl"
      hide-footer
      title="Transaction History"
    >
      <PayHistory :my_modal="this.$bvModal" :applicant="applicant" />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { ToggleButton } from "vue-js-toggle-button";
import VueElementLoading from "vue-element-loading";
import PassportElem from "@/Layout/Components/ImageUpload";
import Signature from "@/Layout/Components/ImageUpload";
import MakePayment from "@/Pages/Revenue/Client/Widget/MakePayment1";
import PayHistory from "./Partials/PayHistory";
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
  props: {
    applicant: Object,
  },
  components: {
    PageTitle,
    ToggleButton,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    PassportElem,
    MakePayment,
    PayHistory,
    Signature,
  },
  data() {
    return {
      loading: false,
      loading_text: "",
      getSchoolLoading: false,
      getSchoolTwoLoading: false,
      getSchoolThreeLoading: false,
      hideFormStatus: false,
      heading: "Ogun State Technical & Vocational Education Board (OGSTVEB)",
      subheading: ".",
      icon: "pe-7s-plane icon-gradient bg-tempting-azure",
      form: {
        applicant_id: this.applicant.id,
        user: {
          user_id: this.applicant.user.id,
          learner_id: this.applicant.user.userid,
          fname: this.applicant.user.fname,
          lname: this.applicant.user.lname,
          mname: this.applicant.user.mname,
          sex: this.applicant.user.sex,
          dob: this.applicant.user.dob,
          stid: this.applicant.user.lga && this.applicant.user.lga.state_id,
          lga_id: this.applicant.user.lga_id,
          image: "",
          address: this.applicant.user.address,
        },
        screening: {
          p_full_name: this.applicant.p_full_name,
          p_phone: this.applicant.p_phone,
          p_address: this.applicant.p_address,
        },

        prev_sch: {
          id: this.applicant.prev_sch_id,
          name: this.applicant.prev_sch_name,
          category: this.applicant.prev_sch_category,
          address: this.applicant.prev_sch_address,
          state_id:
            this.applicant.prev_school_lga &&
            this.applicant.prev_school_lga.state_id,
          // state_id:
          //   this.applicant.prev_school_lga &&
          //   this.applicant.prev_school_lga.state_id,
          lga_id: this.applicant.prev_school_lga_id,
          year_one: this.applicant.prev_sch_year_one,
          cur_class: this.applicant.prev_sch_cur_class,
          head_teacher_name: this.applicant.prev_sch_head_teacher,
          image: "",
        },
        school_choice1: {
          lga_id:
            this.applicant.school_choice_one &&
            this.applicant.school_choice_one.lga.id,
          school_id:
            this.applicant.school_choice_one &&
            this.applicant.school_choice_one.id,
          technical_subject_map_id:
            (this.applicant &&
              this.applicant.school_choice_one &&
              this.applicant.school_choice_one.subject_id1) ??
            (this.applicant && this.applicant.subject_id1),
        },
        school_choice2: {
          lga_id:
            this.applicant.school_choice_two &&
            this.applicant.school_choice_two.lga.id,
          school_id:
            this.applicant.school_choice_two &&
            this.applicant.school_choice_two.id,
          technical_subject_map_id2:
            (this.applicant.school_choice_two &&
              this.applicant.school_choice_two.subject_id2) ??
            (this.applicant && this.applicant.subject_id2),
        },
        school_choice3: {
          lga_id:
            this.applicant.school_choice_three &&
            this.applicant.school_choice_three.lga.id,
          school_id:
            this.applicant.school_choice_three &&
            this.applicant.school_choice_three.id,
          technical_subject_map_id3:
            (this.applicant.school_choice_three &&
              this.applicant.school_choice_three.subject_id3) ??
            (this.applicant && this.applicant.subject_id3),
        },
        tvet: this.applicant.tvet ?? {},
      },
      my_payables: [],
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
      selected_payable: {},
      check_platform_paid: "",
      subjects: {},
      subjects2: {},
      subjects3: {},
      school_subject_loading3: false,
      school_subject_loading2: false,
      school_subject_loading: false,
    };
  },

  layout: (h, page) => h(Main, [page]),
  methods: {
    getDataImg(data) {
      this.form.user.image = data;
    },
    getDataResultImg(data) {
      this.form.prev_sch.image = data;
    },
    getSignature(data) {
      this.form.tvet.signature = data;
    },
    getGuardianSignature(data) {
      this.form.tvet.guardian_signature = data;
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
    // fetchOgunLga() {
    //   axios
    //     .get("/api/state/lgas/27")
    //     .then((res) => {
    //       this.ogunLgas = res.data;
    //     })
    //     .catch((err) => {});
    // },
    fetchOgunTecnhnicalLga() {
      axios
        .get("/api/state/technical_lgas/27")
        .then((res) => {
          this.ogunLgas = res.data;
        })
        .catch((err) => {});
    },
    getSchoolChoiceOne(lga) {
      this.getSchoolLoading = true;
      axios
        .post(
          this.route(
            "learners_enrollment.technical_screening_test.client.form.get_admission_schools",
            {
              admission_id: this.applicant.admission_id,
            }
          ),
          { lga_id: lga, sex: this.form.user.sex }
        )
        .then((res) => {
          this.schoolOne = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolLoading = false;
        });
    },
    getSchoolChoiceTwo(lga) {
      this.getSchoolTwoLoading = true;
      axios
        .post(
          this.route(
            "learners_enrollment.technical_screening_test.client.form.get_admission_schools",
            {
              admission_id: this.applicant.admission_id,
            }
          ),
          { lga_id: lga, sex: this.form.user.sex }
        )
        .then((res) => {
          this.schoolTwo = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolTwoLoading = false;
        });
    },
    getSchoolChoiceThree(lga) {
      this.getSchoolThreeLoading = true;
      axios
        .post(
          this.route(
            "learners_enrollment.technical_screening_test.client.form.get_admission_schools",
            {
              admission_id: this.applicant.admission_id,
            }
          ),
          { lga_id: lga, sex: this.form.user.sex }
        )
        .then((res) => {
          this.schoolThree = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.getSchoolThreeLoading = false;
        });
    },
    getSchoolSubject(school_id) {
      this.school_subject_loading = true;
      axios
        .post(
          this.route(
            "learners_enrollment.technical_screening_test.school_subject",
            {
              school_id: school_id,
            }
          )
        )
        .then((res) => {
          this.subjects = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.school_subject_loading = false;
        });
    },
    getSchoolSubject2(school_id) {
      this.school_subject_loading2 = true;
      axios
        .post(
          this.route(
            "learners_enrollment.technical_screening_test.school_subject",
            {
              school_id: school_id,
            }
          )
        )
        .then((res) => {
          this.subjects2 = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.school_subject_loading2 = false;
        });
    },
    getSchoolSubject3(school_id) {
      this.school_subject_loading3 = true;
      axios
        .post(
          this.route(
            "learners_enrollment.technical_screening_test.school_subject",
            {
              school_id: school_id,
            }
          )
        )
        .then((res) => {
          this.subjects3 = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.school_subject_loading3 = false;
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
          if (
            !this.form.user.image ||
            this.form.user.image ==
              "https://ik.imagekit.io/edx82gwzy/istockphoto-1332100919-612x612.jpg?updatedAt=1710424155848"
          ) {
            return this.$swal(
              "Cancelled",
              "Please Upload Student Photo",
              "info"
            );
          }
          if (this.form.user.learner_id == null) {
            if (!this.form.prev_sch.image) {
              return this.$swal(
                "Cancelled",
                "Please Upload Previous School Result",
                "info"
              );
            }
          }

          this.loading = true;
          this.loading_text = "Submitting application form. Please wait...";
          this.form.physical_challeng_details = this.selectedChallenges;
          this.form.admYear = this.$page.props.active_session.session_name;

          axios
            .post(
              route(
                "learners_enrollment.technical_screening_test.client.form.submit",
                {
                  applicant_id: this.applicant.id,
                }
              ),
              this.form // Pass the form data as the second argument
            )
            .then((res) => {
              this.loading = false;
              toastr.success(res.data.message);

              if (res.data.message == "completed") {
                this.$inertia.visit(
                  route(
                    "learners_enrollment.technical_screening_test.client.index"
                  )
                );
              }
            })
            .catch((err) => {
              this.loading = false;
              console.log(err);
              toastr.error(err.response.data.message);
            })
            .finally(() => {
              this.loading = false;
              this.loading_text = "";
            });

          //   this.$inertia.visit(
          //     route(
          //       "learners_enrollment.technical_screening_test.client.form.submit",
          //       {
          //         applicant_id: this.applicant.id,
          //       }
          //     ),
          //     {
          //       method: "post",
          //       data: this.form,

          //       onError: (errors) => {
          //         if (errors.response.status == 500) {
          //           this.$swal("Error", errors, "error");
          //         } else {
          //           this.$swal("Error", errors, "error");
          //         }
          //       },
          //       onFinish: (visit) => {
          //         this.loading = false;
          //         this.loading_text = "";
          //       },
          //       onSuccess: (page) => {
          //         console.log(page, 3333);
          //       },
          //     }
          //   );
          // } else {
          //   this.$swal("Cancelled", "Operation Cancelled", "info");
          //   this.loading = false;
        }
      });
    },
    reloadPage() {
      window.location.reload();
    },
    async determinMyPayable() {
      await axios
        .get(
          route(
            "learners_enrollment.technical_screening_test.client.payment.get_my_payables",
            {
              applicant_id: this.applicant.id,
            }
          )
        )
        .then((res) => {
          this.my_payables = res.data.data;
          this.check_platform_paid = res.data.check_platform_paid
            ? res.data.check_platform_paid
            : "";
        })
        .catch((err) => {
          console.log(err);
        });
    },

    setCurrent(p) {
      this.selected_payable = p;
    },
  },
  mounted() {
    this.determinMyPayable();
    this.fetchStates();
    this.fetchAllStates();
    this.fetchOgunTecnhnicalLga();
    this.fetchLgaOrigin(this.form.user.stid);
    this.fetchPrevSchoolLga(this.form.prev_sch.state_id);
    this.getSchoolChoiceOne(this.form.school_choice1.lga_id);
    this.getSchoolChoiceTwo(this.form.school_choice2.lga_id);
    this.getSchoolChoiceThree(this.form.school_choice3.lga_id);
    this.hideFormStatus = this.applicant.user.userid ? true : false;

    this.getSchoolSubject(this.form.school_choice1.school_id);
    this.getSchoolSubject2(this.form.school_choice2.school_id);
    this.getSchoolSubject3(this.form.school_choice3.school_id);
  },
};
</script>

<style scoped>
.long {
  white-space: normal;
  max-width: 300px;
  text-align: left;
}

.consent-card {
  border-radius: 5px;
  border: 1px solid rgb(214, 208, 208);
}

.consent-card p {
  line-height: 25px;
  font-weight: 500;
  font-size: 16px;
}

.line {
  border-right: 1px solid rgb(214, 208, 208);
  height: 10vh;
}
</style>
