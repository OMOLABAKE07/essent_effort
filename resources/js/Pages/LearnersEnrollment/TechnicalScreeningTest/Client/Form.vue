<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-md-12" v-if="my_payables && my_payables.length > 0">
          <div class="card">
            <div class="card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon fa fa-money mr-3 text-muted opacity-6">
                </i>
                Application Payables
              </div>
              <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button type="button" tabindex="0" class="dropdown-item"
                      @click="$bvModal.show('transaction-history')">
                      <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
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
                    <tr v-for="(payable, index) in my_payables && my_payables" :key="index">
                      <td>{{ index + 1 }}</td>
                      <td>
                        {{ payable.payment_schedule.session.session_name }}
                        {{ payable.payment_schedule.payment_name.name }}
                      </td>
                      <td>{{ payable.payment_schedule.amount }}</td>
                      <td>
                        <button class="btn btn-sm btn-primary" v-if="payable.payment_schedule.amount === '500'" @click="
      setCurrent({ payable, applicant });
    $bvModal.show('make-payment-widget');
    ">
                          Pay Now
                        </button>
                        <button class="btn btn-sm btn-primary" v-if="payable.payment_schedule.amount === '5000'"
                          :disabled="check_platform_paid && check_platform_paid === null
      " @click="
      setCurrent({ payable, applicant });
    $bvModal.show('make-payment-widget');
    ">
                          Pay Now
                        </button>
                        <!-- <button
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
                        </button> -->
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-12" v-if="my_payables && my_payables.length == 0">
          <div class="mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"> </i>
                Application Form
              </div>
              <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                  <span slot="button-content">
                    <font-awesome-icon icon="th" />
                  </span>
                  <div>
                    <button type="button" tabindex="0" class="dropdown-item"
                      @click="$bvModal.show('transaction-history')">
                      <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                      <span>My Payments</span>
                    </button>
                  </div>
                </b-dropdown>
              </div>
            </div>
            <div class="card-body">
              <VueElementLoading :active="loading" :text="loading_text" spinner="line-scale" color="var(--primary)" />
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
              <form @submit.prevent="submitApplication">
                <section>
                  <h5>B. CANDIDATE’S PERSONAL INFORMATION</h5>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                        </i>
                        Personal Information
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-sm-3">
                          <PassportElem :formTitle="formTitle" :imgType="imgType" @imgData="getDataImg($event)"
                            :prev_img="this.applicant.user.image" />
                        </div>
                        <div class="col-sm-9">
                          <div class="row">
                            <div class="col-sm-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Surname</span>
                                </div>
                                <input type="text" class="form-control" v-model="form.user.lname" required
                                  :readonly="hideFormStatus" />
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">First Name</span>
                                </div>
                                <input type="text" class="form-control" v-model="form.user.fname" required
                                  :readonly="hideFormStatus" />
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Middle Name</span>
                                </div>
                                <input type="text" class="form-control" v-model="form.user.mname" required
                                  :readonly="hideFormStatus" />
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              ARE YOU PHYSICALLY CHALLENGED?
                              <toggle-button v-model="form.user.physical_challeng" :labels="{
      checked: 'Yes',
      unchecked: 'No',
    }" :color="{
      checked: '#008000',
      unchecked: '#FF0000',
    }" :width="80" @change="updateSettings($event)" />
                              <div v-if="form.user.physical_challeng == true">
                                <b-form-group v-slot="{ ariaDescribedby }">
                                  <b-form-checkbox-group id="checkbox-group-class" v-model="selectedChallenges"
                                    :aria-describedby="ariaDescribedby" name="checkbox-group-program">
                                    <b-form-checkbox :value="p.value" v-for="(p, index) in physicalChallenges"
                                      :key="index">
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
                                <select class="form-control custom-select" v-model="form.user.sex"
                                  :readonly="hideFormStatus" required>
                                  <option value="">-- choose --</option>
                                  <option value="male">Male</option>
                                  <option value="female">Female</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-sm-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Date of Birth</span>
                                </div>
                                <input type="date" class="form-control" v-model="form.user.dob" required
                                  :readonly="hideFormStatus" />
                              </div>
                            </div>
                            <div class="col-md-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">State of Origin</span>
                                </div>
                                <select class="form-control custom-select" v-model="form.user.stid" required
                                  @change="fetchLgaOrigin(form.user.stid)">
                                  <option value="">-- choose --</option>
                                  <option v-for="state in all_states" :key="state.id" :value="state.id">
                                    {{ state.stname }}
                                  </option>
                                </select>
                              </div>
                            </div>
                            <div class="col-md-6 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text" v-if="lgaLoading == true">
                                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                  </span>
                                  <span class="input-group-text" v-else>L.G.A Of Origin</span>
                                </div>
                                <select class="form-control custom-select" v-model="form.user.lga_id" required>
                                  <option value="">-- choose --</option>
                                  <option v-for="lga in lgaOrigin" :key="lga.id" :value="lga.id">
                                    {{ lga.lganame }}
                                  </option>
                                </select>
                              </div>
                            </div>
                            <div class="col-sm-12 mb-3">
                              <div class="input-group">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">Residential Address</span>
                                </div>
                                <textarea type="text" class="form-control" v-model="form.user.address"
                                  required></textarea>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-2">
                    <div class="card-header">
                      <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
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
                            <input type="text" class="form-control" v-model="form.screening.p_full_name" required />
                          </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Phone No.</span>
                            </div>
                            <input type="text" class="form-control" v-mask="'###########'"
                              v-model="form.screening.p_phone" required />
                          </div>
                        </div>
                        <div class="col-sm-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Address</span>
                            </div>
                            <textarea type="text" class="form-control" v-model="form.screening.p_address"
                              required></textarea>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="card mb-3">
                    <div class="card-header">
                      <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                        </i>
                        SCHOOL ATTENDED
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row" v-if="applicant.prev_sch_id && applicant.prev_sch_id > 0
      ">
                        <div class="col-sm-12 col-12 mb-3">
                          <div class="alert alert-info">
                            <div class="card">
                              <p class="p-3">PREVIOUS SCHOOL INFORMATION</p>
                              <table class="table table-striped table-bordered p-3">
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
                        <div class="row">
                          <div class="col-md-8">
                            <h6>Your Previous School Information</h6>
                            <hr />
                            <div class="row">
                              <div class="col-sm-8 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">School Name</span>
                                  </div>
                                  <input type="text" class="form-control" v-model="form.prev_sch.name" required />
                                </div>
                              </div>
                              <div class="col-sm-4 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">School Category</span>
                                  </div>
                                  <select class="form-control custom-select" v-model="form.prev_sch.category" required>
                                    <option value="">-- choose --</option>
                                    <option value="public">Public</option>
                                    <option value="private">Private</option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-sm-12 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Address</span>
                                  </div>
                                  <textarea type="text" class="form-control" v-model="form.prev_sch.address"
                                    required></textarea>
                                </div>
                              </div>
                              <div class="col-sm-4 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">State</span>
                                  </div>
                                  <select class="form-control custom-select" v-model="form.prev_sch.state_id" @change="
      fetchPrevSchoolLga(form.prev_sch.state_id)
      " required>
                                    <option value="">-- choose --</option>
                                    <option v-for="state in all_states" :key="state.id" :value="state.id">
                                      {{ state.stname }}
                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-sm-4 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text" v-if="lgaLoading == true">
                                      <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                    </span>
                                    <span class="input-group-text" v-else>LGA</span>
                                  </div>
                                  <select class="form-control custom-select" v-model="form.prev_sch.lga_id" required>
                                    <option value="">-- choose --</option>
                                    <option v-for="prevLga in prevSchoolLga" :key="prevLga.id" :value="prevLga.id">
                                      {{ prevLga.lganame }}
                                    </option>
                                  </select>
                                </div>
                              </div>

                              <div class="col-sm-4 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Year Admitted to Class</span>
                                  </div>
                                  <input type="number" class="form-control" v-mask="'####'"
                                    v-model="form.prev_sch.year_one" required />
                                </div>
                              </div>

                              <div class="col-sm-4 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Present Class</span>
                                  </div>
                                  <select class="form-control custom-select" v-model="form.prev_sch.cur_class" required>
                                    <option value="">-- choose --</option>
                                    <option value="JSS 3">JSS 3</option>
                                    <option value="SSS 3">SSS 3</option>
                                  </select>
                                </div>
                              </div>

                              <div class="col-sm-8 mb-3">
                                <div class="input-group">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text">Name of Head Teacher</span>
                                  </div>
                                  <input type="text" class="form-control" v-model="form.prev_sch.head_teacher_name"
                                    required />
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      What kind of organization runs the school that you are currently attending for the
                                      2023/2024 school year?</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      By what means did you go to school during the 2023/2024 school year?</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      If not boarding, how much time did it take you to get to school? (In
                                      Minutes)?</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      Did you have a scholarship during the 2023/2024 school year?</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      If yes, how many years did the scholarship cover? Specify</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      Did you ever repeat any class during Primary, Junior Secondary, or Senior
                                      Secondary?</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-4">
                            <h6>Upload Last Report Card</h6>
                            <hr />
                            <PassportElem :formTitle="'Last Result JPEG'" :imgType="imgType" :type="'file'"
                              @imgData="getDataResultImg($event)" :prev_img="applicant.prev_sch_report_card" />
                            <div class="d-flex">
                              <div class="col-md-8"></div>
                              <div class="col-md-4">
                                <button class="btn btn-block btn-primary ">Save</button>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="card mb-1">
                    <h5 class="text-info p-2 font-weight-bold">
                      Note: Scholarship is available for girls who select technical trades like Mechanical, Electrical,
                      Fabrication and Welding, Furniture making, AC and Refrigerator Maintenance etc.
                    </h5>
                  </div>
                  <div class="card mb-3">
                    <div class="card-header">
                      <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                        </i>
                        School Choice
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="alert alert-info">
                        Pls choose the choice of school and subject of choice
                        you want to enrol your ward to.<br />
                        <b style="color: red">Please note that your 1st choice of school will
                          automatically serve as your Examination Centre. </b>
                      </div>
                      <div class="alert alert-success">
                        <h5>1st Choice</h5>
                        <div class="row">
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">L.G.A</span>
                              </div>
                              <select class="form-control custom-select" v-model="form.school_choice1.lga_id" @change="
      getSchoolChoiceOne(form.school_choice1.lga_id)
      " required>
                                <option value="">-- choose --</option>
                                <option v-for="lga in ogunLgas" :key="lga.id" :value="lga.id">
                                  {{ lga.lganame }}
                                </option>
                              </select>
                            </div>
                          </div>

                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text" v-if="getSchoolLoading == true">
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>School</span>
                              </div>
                              <select class="form-control custom-select" v-model="form.school_choice1.school_id"
                                required @change="
      getSchoolSubject(
        form.school_choice1.school_id
      )
      ">
                                <option value="">-- choose --</option>
                                <option v-for="sch in schoolOne" :key="sch.id" :value="sch.id">
                                  {{ sch.school_name }} (
                                  {{ sch.school_code }} )
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text" v-if="school_subject_loading == true">
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>Subject Choice</span>
                              </div>
                              <select class="form-control custom-select" v-model="form.school_choice1.technical_subject_map_id
      " required>
                                <option value="">-- choose --</option>
                                <option v-for="sub in subjects" :key="sub.subject_id" :value="sub.subject_id">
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
                              <select class="form-control custom-select" v-model="form.school_choice2.lga_id" @change="
      getSchoolChoiceTwo(form.school_choice2.lga_id)
      " required>
                                <option value="">-- choose --</option>
                                <option v-for="lga in ogunLgas" :key="lga.id" :value="lga.id">
                                  {{ lga.lganame }}
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text" v-if="getSchoolTwoLoading == true">
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>School</span>
                              </div>
                              <select class="form-control custom-select" v-model="form.school_choice2.school_id"
                                required @change="
      getSchoolSubject2(
        form.school_choice2.school_id
      )
      ">
                                <option value="">-- choose --</option>
                                <option v-for="sch in schoolTwo" :key="sch.id" :value="sch.id">
                                  {{ sch.school_name }} (
                                  {{ sch.school_code }} )
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text" v-if="school_subject_loading2 == true">
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>Subject Choice</span>
                              </div>
                              <select class="form-control custom-select" v-model="form.school_choice2.technical_subject_map_id2
      " required>
                                <option value="">-- choose --</option>
                                <option v-for="sub in subjects2" :key="sub.subject_id" :value="sub.subject_id">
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
                              <select class="form-control custom-select" v-model="form.school_choice3.lga_id" @change="
      getSchoolChoiceThree(
        form.school_choice3.lga_id
      )
      ">
                                <option value="">-- choose --</option>
                                <option v-for="lga in ogunLgas" :key="lga.id" :value="lga.id">
                                  {{ lga.lganame }}
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text" v-if="getSchoolThreeLoading == true">
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>School</span>
                              </div>
                              <select class="form-control custom-select" v-model="form.school_choice3.school_id"
                                required @change="
      getSchoolSubject3(
        form.school_choice3.school_id
      )
      ">
                                <option value="">-- choose --</option>
                                <option v-for="sch in schoolThree" :key="sch.id" :value="sch.id">
                                  {{ sch.school_name }} (
                                  {{ sch.school_code }} )
                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-sm-4 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text" v-if="school_subject_loading3 == true">
                                  <i class="fa fa-spinner fa-pulse fa-1x"></i>
                                </span>
                                <span class="input-group-text" v-else>Subject Choice</span>
                              </div>
                              <select class="form-control custom-select" v-model="form.school_choice3.technical_subject_map_id3
      " required>
                                <option value="">-- choose --</option>
                                <option v-for="sub in subjects3" :key="sub.subject_id" :value="sub.subject_id">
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
                  <div class="card">
                    <div class="card-header">
                      <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                        </i>
                        Reference Information <span class="text-info fs-6">Note: Please provide information of an adult
                          who is close to you and supports your application and consent for the baseline.</span>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">First Name</span>
                            </div>
                            <input type="text" class="form-control" />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Last Name</span>
                            </div>
                            <input type="text" class="form-control" />
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Phone No.</span>
                            </div>
                            <input type="number" class="form-control" />
                          </div>
                        </div>
                        <div class="col-md-6">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Address</span>
                            </div>
                            <textarea type="text" class="form-control" v-model="form.prev_sch.address"
                              required></textarea>
                          </div>
                        </div>
                      </div>
                      <div class="d-flex">
                        <div class="col-md-8"></div>
                        <div class="col-md-4">
                          <button class="btn btn-block btn-primary ">Save</button>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                          <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                          </i>
                          <b>PART B:</b> <span class="text-info fs-6">Optional – Applicants can choose to complete this
                            section or not. However, we encourage all candidates to complete this section as
                            well.</span>
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="d-flex">
                          <div class="col-md-6 alert alert-info">
                            <h5><b>Consent Form</b></h5>
                            <div class="consent-card p-3">
                              <p>
                                As an applicant for the program we need to ask you a few additional questions related to
                                your socioeconomic background, this is to enhance the progress of the program. It takes
                                about
                                10 minutes to complete these questions and you can choose to skip any question you are
                                uncomfortable with. We require you get consent from your parent/guardian to collect this
                                baseline data from you.
                              </p>
                              <p style="text-indent: 10px;">
                                I agree that the following information, including personal data and assessment results,
                                can be collected and used for program administration and research purposes. By clicking
                                accept, you confirm you have read and understood
                                the above information and your parent/guardian have agreed to allow you participate in
                                the
                                data collection for the OgSTEP TVET program.
                              </p>
                            </div>
                            <div class="d-flex mt-1">
                              <div><input type="checkbox"></div>
                              <div>
                                <p class="text-info ml-2">I have gone through the form and hereby give consent to the
                                  usage of my data for the Ogun TVET application
                                  Parent/Guradian Name Applicant Name Relationship to Applicant</p>
                              </div>
                            </div>
                          </div>
                          <div class="col-md-6">
                            <div>
                              <hr>
                            </div>
                            <div class="input-group mb-3">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Parent/Guradian Name</span>
                              </div>
                              <input type="text" class="form-control" />
                            </div>
                            <div class="input-group mb-3">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Applicant Name</span>
                              </div>
                              <input type="text" class="form-control" />
                            </div>
                            <div class="input-group mb-3">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Relationship to Applicant</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                            <div class="input-group mb-3">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Phone No.</span>
                              </div>
                              <input type="number" class="form-control" v-mask="'###########'" />
                            </div>
                            <div class="row d-flex">
                              <div class="col-md-6 mt-2 line"></div>
                              <div class="col-md-6 mt-4">
                                <div class="input-group mb-3">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text" id="inputGroupFileAddon01">Signature</span>
                                  </div>
                                  <div class="custom-file">
                                    <input type="file" class="custom-file-input" id="inputGroupFile01"
                                      aria-describedby="inputGroupFileAddon01">
                                    <label class="custom-file-label" for="inputGroupFile01">Select an Image</label>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="d-flex">
                        <div class="col-md-8"></div>
                        <div class="col-md-4">
                          <button class="btn btn-block btn-primary ">Save</button>
                        </div>
                      </div>
                    </div>
                  </div>
                    <div class="card">
                      <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                          <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                          </i>
                          Baseline Data Collection <span class="text-info fs-6">Information on Applicants</span>
                        </div>
                      </div>
                    </div>
                    <div class="card-body">
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"> Age at your last birthday</span>
                            </div>
                            <input type="text" class="form-control" />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Marital Status</span>
                            </div>
                            <select class="form-control custom-select">
                              <option value=""></option>
                              <option>

                              </option>
                            </select>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Do you have Children</span>
                            </div>
                            <select class="form-control custom-select">
                              <option value=""></option>
                              <option>

                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">If Yes, How many</span>
                            </div>
                            <input type="text" class="form-control" />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"> How many Sisters do you have</span>
                            </div>
                            <input type="text" class="form-control" />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text"> How many brothers do you have</span>
                            </div>
                            <input type="text" class="form-control" />
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Religion</span>
                            </div>
                            <select class="form-control custom-select">
                              <option value=""></option>
                              <option>

                              </option>
                            </select>
                          </div>
                        </div>
                        <div class="col-md-6 mb-3">
                          <div class="input-group">
                            <div class="input-group-prepend">
                              <span class="input-group-text">Ethnic Group</span>
                            </div>
                            <select class="form-control custom-select">
                              <option value=""></option>
                              <option>

                              </option>
                            </select>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="d-flex">
                      <div class="col-md-8"></div>
                      <div class="col-md-4">
                        <button class="btn btn-block btn-primary ">Save</button>
                      </div>
                    </div>
                    <div class="card">
                      <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                          <i class="header-icon lnr-dice mr-3 text-muted opacity-6">
                          </i>
                          Physical Challenge
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="d-flex">
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Do you have difficulty in speaking?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Do you have difficulty seeing, even if wearing
                                  glasses?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="d-flex">
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Do you have difficulty hearing, even if using a hearing
                                  aid?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Do you have difficulty walking or climbing steps?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="d-flex">
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Do you have difficulty remembring or
                                  concentrating?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Other physical challenges, please specify</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="d-flex">
                          <div class="col-md-8"></div>
                          <div class="col-md-4">
                            <button class="btn btn-block btn-primary ">Save</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                          How often are you allowed to do the following activities alone without an adult present?
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="d-flex">
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Go to after school activities (like sports clubs)?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Go to a party with boys and girls?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="d-flex">
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Meet with friends after school ??</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Go to community center/movies/youth center?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="d-flex">
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Go to church/mosque/temple or religious center?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Visit a friend of the opposite sex?</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="d-flex">
                          <div class="col-md-8"></div>
                          <div class="col-md-4">
                            <button class="btn btn-block btn-primary ">Save</button>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="card">
                      <div class="card-header">
                        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                          Please indicate the degree to which you agree with each of the following statements?
                        </div>
                      </div>
                      <div class="card-body">
                        <div class="d-flex">
                          <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      WI set short-term goals for myself. (Some examples of short-term goals include completing this
                                       school term and planning out what to do during the next school holiday.)</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      I set long-term goals for myself. (Some examples of long-term goals are 
                                      finishing your education or choosing a career path)</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                        </div>
                        <div class="d-flex">
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">I make plans to help me achieve my goals</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">I feel proud when I achieve my goals</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="d-flex">
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">I am able to prioritize multiple goals</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Setting goals for myself is good for my success</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                            <div class="input-group">
                              <div class="input-group-prepend">
                                <span class="input-group-text">Setting goals for myself is good for my family's success</span>
                              </div>
                              <select class="form-control custom-select">
                                <option value=""></option>
                                <option>

                                </option>
                              </select>
                            </div>
                          </div>
                          <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      When you are about 25 years old or older, what job would you like to be doing?</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      Given your current situation do you expect you will be able to get that kind of job?</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      Imagine you had no constraints and could study for as long as 
                                      you liked, or go back to school if you have already left. What level of formal education would you like to complete?</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                              <div class="col-md-6 mb-3">
                                <div class="input-group" style="align-items: stretch;">
                                  <div class="input-group-prepend">
                                    <span class="input-group-text long">
                                      Given your current situation do you expect you will reach that level of education?</span>
                                  </div>
                                  <select class="form-control custom-select"
                                    style="flex: 1 ;height: 90px; max-width: 300px;">
                                    <option value=""></option>
                                    <option>

                                    </option>
                                  </select>
                                </div>
                              </div>
                        </div>
                        <div class="d-flex">
                          <div class="col-md-8"></div>
                          <div class="col-md-4">
                            <button class="btn btn-block btn-primary ">Save</button>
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
      </div>
    </transition>
    <b-modal id="make-payment-widget" hide-footer size="md" title="Make Payment">
      <MakePayment :payment_schedule="selected_payable" :my_modal="this.$bvModal" />
    </b-modal>

    <b-modal id="transaction-history" size="xl" hide-footer title="Transaction History">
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
        tvet: {},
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
    updateSettings(event) {
      this.form.physical_challeng = event.value;
    },
    fetchStates() {
      axios
        .get(route("api.states_without_ogun"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => { });
    },
    fetchAllStates() {
      axios
        .get(route("api.states"))
        .then((res) => {
          this.all_states = res.data;
        })
        .catch((err) => { });
    },
    fetchLgaOrigin(state_id) {
      this.lgaLoading = true;
      axios
        .get("/api/state/lgas/" + state_id)
        .then((res) => {
          this.lgaOrigin = res.data;
        })
        .catch((err) => { })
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
        .catch((err) => { })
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
        .catch((err) => { });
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
        .catch((err) => { })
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
        .catch((err) => { })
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
        .catch((err) => { })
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
        .catch((err) => { })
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
        .catch((err) => { })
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
        .catch((err) => { })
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
          this.$inertia.visit(
            route(
              "learners_enrollment.technical_screening_test.client.form.submit",
              {
                applicant_id: this.applicant.id,
              }
            ),
            {
              method: "post",
              data: this.form,

              onError: (errors) => {
                if (errors.response.status == 500) {
                  this.$swal("Error", errors, "error");
                } else {
                  this.$swal("Error", errors, "error");
                }
              },
              onFinish: (visit) => {
                this.loading = false;
                this.loading_text = "";
              },
            }
          );
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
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
