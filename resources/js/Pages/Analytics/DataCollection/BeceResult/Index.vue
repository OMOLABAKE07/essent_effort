<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>
      <div>
        <div class="card mt-5">
          <div class="card-header">
            <h5 class="card-title">BECE Report Analytics</h5>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-4 mb-2">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Admission Session</span>
                  </div>
                  <select
                    class="form-control custom"
                    v-model="filters.session_id"
                    @change="
                      getChatData(filters.session_id);
                      get_bece_result_breakdown(filters.session_id);
                      get_bece_result(filters.session_id);
                      get_session_id(filters.session_id);
                      getStudentQualifiedForResult(filters.session_id);
                    "
                  >
                    <option value="">--select session--</option>
                    <option
                      v-for="s in sessions.data"
                      :value="s.id"
                      :key="s.id"
                    >
                      {{ s.session_name }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="row mt-3">
              <div class="col-md-8">
                <div class="main-card mb-3 card">
                  <div class="card-header">
                    <h5 class="card-title">BECE Candidates Distribution</h5>
                    <div class="text-right"></div>
                  </div>
                  <div class="card-body">
                    <div
                      class="widget-chart-wrapper widget-chart-wrapper-lg opacity-10 m-0"
                    >
                      <VueElementLoading
                        :active="loading"
                        spinner="line-scale"
                        color="var(--primary)"
                      />
                      <BarChat
                        v-if="!loading"
                        :chartdata="chartdata"
                        :options="chatoptions"
                        :key="chatComponentKey"
                      />
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div>
                  <div
                    class="card mb-3 text-left"
                    style="border-radius: 15px !important"
                  >
                    <VueElementLoading
                      :active="loading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <div class="card-body">
                      <span
                        class="text-center font-weight-bolder mx-auto d-block"
                        >Total Applicants
                        <!-- <span class="text-primary pl-3 font-weight-light"
                          >{{ total_students.toLocaleString() }} -->

                        <div
                          class="action_div text-capitalize actions-icon-btn"
                        >
                          <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                          >
                            <span slot="button-content">
                              <span class="text-info">{{
                                total_students.toLocaleString()
                              }}</span>
                            </span>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="$bvModal.show('show_total_applicants')"
                              >
                                <span> View </span>
                              </button>

                              <button
                                type="button"
                                tabindex="1"
                                class="dropdown-item"
                              >
                                <span> Export to excel</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>

                        <!-- </span -->
                      </span>
                      <div class="row pt-3">
                        <div class="col-6 border-right pt-3">
                          <span class="font-weight-bold">
                            <!-- Male : -->
                            <span
                              class="ml-3 text-right text-primary"
                              style="font-weight: 500; font-size: 12px"
                            >
                              <span class="">
                                <!-- {{ total_male.toLocaleString() }} -->
                                <!-- {{ qualifications.permanent }} -->
                                <div
                                  class="action_div text-capitalize actions-icon-btn"
                                >
                                  <div class="row">
                                    <div class="col-md-6 pt-2">Male :</div>
                                    <div class="col-md-6">
                                      <b-dropdown
                                        toggle-class="btn-icon btn-icon-only"
                                        variant="link"
                                        right
                                      >
                                        <span slot="button-content">
                                          <span class="text-info mt-0 pt-0">{{
                                            total_male.toLocaleString()
                                          }}</span>
                                        </span>
                                        <div>
                                          <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="
                                              $bvModal.show(
                                                'show_total_male_applicants'
                                              )
                                            "
                                          >
                                            <span> View </span>
                                          </button>

                                          <button
                                            type="button"
                                            tabindex="1"
                                            class="dropdown-item"
                                          >
                                            <span> Export to excel</span>
                                          </button>
                                        </div>
                                      </b-dropdown>
                                    </div>
                                  </div>
                                </div>
                              </span>
                            </span>
                          </span>
                          <br />
                          <br />
                          <span>
                            <span
                              class="ml-3 text-right text-primary"
                              style="font-weight: 500; font-size: 12px"
                            >
                              <!-- {{ qualifications.pta }} -->
                            </span>
                          </span>
                        </div>
                        <div class="col-6 border-right pt-3">
                          <span class="font-weight-bold">
                            <!-- Male : -->
                            <span
                              class="ml-3 text-right text-primary"
                              style="font-weight: 500; font-size: 12px"
                            >
                              <span class="">
                                <!-- {{ total_male.toLocaleString() }} -->
                                <!-- {{ qualifications.permanent }} -->
                                <div
                                  class="action_div text-capitalize actions-icon-btn"
                                >
                                  <div class="row">
                                    <div class="col-md-6 pt-2">Female :</div>
                                    <div class="col-md-6">
                                      <b-dropdown
                                        toggle-class="btn-icon btn-icon-only"
                                        variant="link"
                                        right
                                      >
                                        <span slot="button-content">
                                          <span class="text-info mt-0 pt-0">{{
                                            total_female.toLocaleString()
                                          }}</span>
                                        </span>
                                        <div>
                                          <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"
                                            @click="
                                              $bvModal.show(
                                                'show_total_female_applicants'
                                              )
                                            "
                                          >
                                            <span> View </span>
                                          </button>

                                          <button
                                            type="button"
                                            tabindex="1"
                                            class="dropdown-item"
                                          >
                                            <span> Export to excel</span>
                                          </button>
                                        </div>
                                      </b-dropdown>
                                    </div>
                                  </div>
                                </div>
                              </span>
                            </span>
                          </span>
                          <br />
                          <br />
                          <span>
                            <span
                              class="ml-3 text-right text-primary"
                              style="font-weight: 500; font-size: 12px"
                            >
                              <!-- {{ qualifications.pta }} -->
                            </span>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="card mb-3 text-left"
                    style="border-radius: 15px !important"
                  >
                    <VueElementLoading
                      :active="certLoading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <div class="card-body">
                      <div class="d-flex justify-content-between">
                        <div class="font-weight-bold">
                          Qua. for CERT:
                          <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                          >
                            <span slot="button-content">
                              <span class="text-info mt-0 pt-0">{{
                                total_male.toLocaleString()
                              }}</span>
                            </span>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show(
                                    'show_total_candidates_qualified_for_cert'
                                  )
                                "
                              >
                                <span> View </span>
                              </button>

                              <button
                                type="button"
                                tabindex="1"
                                class="dropdown-item"
                              >
                                <span> Export to excel</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                        <div class="font-weight-bold ml-5">
                          Not Qua. for CERT:
                          <b-dropdown
                            toggle-class="btn-icon btn-icon-only"
                            variant="link"
                            right
                          >
                            <span slot="button-content">
                              <span class="text-info mt-0 pt-0">{{
                                total_female.toLocaleString()
                              }}</span>
                            </span>
                            <div>
                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                  $bvModal.show(
                                    'show_total_non_qualified_candidates'
                                  )
                                "
                              >
                                <span> View </span>
                              </button>

                              <button
                                type="button"
                                tabindex="1"
                                class="dropdown-item"
                              >
                                <span> Export to excel</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </div>
                      <div class="row mt-4 pt-3">
                        <div class="col-6 border-right">
                          <span class="font-weight-bold d-block">
                            Male :
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <span class="text-info mt-0 pt-0">{{
                                  total_female.toLocaleString()
                                }}</span>
                              </span>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show(
                                      'show_total_male_candidates_qualified_for_cert'
                                    )
                                  "
                                >
                                  <span> View </span>
                                </button>

                                <button
                                  type="button"
                                  tabindex="1"
                                  class="dropdown-item"
                                >
                                  <span> Export to excel</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </span>
                          <span class="font-weight-bold mt-2">
                            Female :
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <span class="text-info mt-0 pt-0">{{
                                  total_female.toLocaleString()
                                }}</span>
                              </span>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show(
                                      'show_total_female_candidates_qualified_for_cert'
                                    )
                                  "
                                >
                                  <span> View </span>
                                </button>

                                <button
                                  type="button"
                                  tabindex="1"
                                  class="dropdown-item"
                                >
                                  <span> Export to excel</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </span>
                          <br />
                          <span>
                            <span
                              class="ml-3 text-primary"
                              style="font-weight: 500; font-size: 12px"
                            >
                            </span>
                          </span>
                        </div>
                        <div class="col-6 pl-3">
                          <span class="font-weight-bold d-flex">
                            Male :
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <span class="text-info mt-0 pt-0">{{
                                  total_female.toLocaleString()
                                }}</span>
                              </span>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show(
                                      'show_total_male_non_qualified_candidates'
                                    )
                                  "
                                >
                                  <span> View </span>
                                </button>

                                <button
                                  type="button"
                                  tabindex="1"
                                  class="dropdown-item"
                                >
                                  <span> Export to excel</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </span>
                          <span class="font-weight-bold mt-2">
                            Female :
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <span class="text-info mt-0 pt-0">{{
                                  total_female.toLocaleString()
                                }}</span>
                              </span>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show(
                                      'show_total_female_non_qualified_candidates'
                                    )
                                  "
                                >
                                  <span> View </span>
                                </button>

                                <button
                                  type="button"
                                  tabindex="1"
                                  class="dropdown-item"
                                >
                                  <span> Export to excel</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </span>
                          <br />
                          <span>
                            <span
                              class="ml-3 text-right text-danger"
                              style="font-weight: 500; font-size: 12px"
                            >
                            </span>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div
                    class="card mb-3 text-left"
                    style="border-radius: 15px !important"
                  >
                    <VueElementLoading
                      :active="resultLoading"
                      spinner="line-scale"
                      color="var(--primary)"
                    />
                    <div class="card-body">
                      <span class="text-center font-weight-bold mx-auto d-block"
                        >Results
                        <!-- <span class="text-primary pl-3 font-weight-light"
                          >{{ total_result.toLocaleString() }}</span
                        > -->
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="text-info mt-0 pt-0">{{
                              total_result.toLocaleString()
                            }}</span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              @click="
                                $bvModal.show('show_total_candidates_result')
                              "
                            >
                              <span> View </span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                            >
                              <span> Export to excel</span>
                            </button>
                          </div>
                        </b-dropdown>
                      </span>
                      <div class="row pt-3">
                        <div class="col-6 border-right pt-3">
                          <span class="font-weight-bold">
                            Male:
                            <!-- <span
                              class="ml-3 text-right text-danger"
                              style="font-weight: 500; font-size: 12px"
                            >
                              <span class="text-primary"> {{ total_male_result.toLocaleString() }} </span>
                            </span> -->
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <span class="text-info mt-0 pt-0">{{
                                  total_male_result.toLocaleString()
                                }}</span>
                              </span>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show(
                                      'show_total_male_candidates_result'
                                    )
                                  "
                                >
                                  <span> View </span>
                                </button>

                                <button
                                  type="button"
                                  tabindex="1"
                                  class="dropdown-item"
                                >
                                  <span> Export to excel</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </span>
                          <br />
                          <br />
                          <span>
                            <span
                              class="ml-3 text-right text-danger"
                              style="font-weight: 500; font-size: 12px"
                            >
                            </span>
                          </span>
                        </div>
                        <div class="col-6 pl-5 pt-3">
                          <span class="font-weight-bold">
                            Female :
                            <!-- <span
                              class="ml-1 text-right text-danger"
                              style="font-weight: 500; font-size: 12px"
                            >
                              <span class="text-primary"> {{ total_female_result.toLocaleString() }} </span>
                            </span> -->
                            <b-dropdown
                              toggle-class="btn-icon btn-icon-only"
                              variant="link"
                              right
                            >
                              <span slot="button-content">
                                <span class="text-info mt-0 pt-0">{{
                                  total_female_result.toLocaleString()
                                }}</span>
                              </span>
                              <div>
                                <button
                                  type="button"
                                  tabindex="0"
                                  class="dropdown-item"
                                  @click="
                                    $bvModal.show(
                                      'show_total_female_candidates_result'
                                    )
                                  "
                                >
                                  <span> View </span>
                                </button>

                                <button
                                  type="button"
                                  tabindex="1"
                                  class="dropdown-item"
                                >
                                  <span> Export to excel</span>
                                </button>
                              </div>
                            </b-dropdown>
                          </span>
                          <span>
                            <span
                              class="ml-3 text-right text-danger"
                              style="font-weight: 500; font-size: 12px"
                            >
                            </span>
                          </span>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row mt-2">
              <div class="col-md-12">
                <div class="table-responsive">
                  <VueElementLoading
                    :active="breakdwonLoading"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th rowspan="2" style="padding-top: 40px !important">
                          SUBJECTS
                        </th>
                        <td rowspan="2" style="width: 10% !important">
                          TOTAL NUMBER OF CANDIDATES
                        </td>
                        <td
                          colspan="3"
                          class="text-center"
                          v-for="grade in bece_grades"
                          :key="grade.id"
                        >
                          {{ grade.remark }}
                        </td>
                        <!---->
                      </tr>
                      <tr class="text-center">
                        <template v-for="grade in bece_grades">
                          <td>Male</td>
                          <td>Female</td>
                          <td>Total</td>
                        </template>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="brkdwn in bece_breakdown" :key="brkdwn.id">
                        <td>{{ brkdwn.subject_name }}</td>
                        <td class="text-center">
                          <span v-if="brkdwn.TOTAL_REGISTERED">
                            <div
                              class="action_div text-capitalize actions-icon-btn"
                            >
                              <b-dropdown
                                toggle-class="btn-icon btn-icon-only"
                                variant="link"
                                right
                              >
                                <span slot="button-content">
                                  <span class="text-info">{{
                                    brkdwn.TOTAL_REGISTERED.toLocaleString()
                                  }}</span>
                                </span>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="
                                      $bvModal.show('show_total_candidates');
                                      get_total_candidates(brkdwn.id);
                                    "
                                  >
                                    <span> View </span>
                                  </button>

                                  <button
                                    type="button"
                                    tabindex="1"
                                    class="dropdown-item"
                                  >
                                    <span> Export to excel</span>
                                  </button>
                                </div>
                              </b-dropdown>
                            </div>
                          </span>
                          <span v-else>-</span>
                        </td>
                        <template v-for="grade in brkdwn.subject_info">
                          <td>
                            <span v-if="grade.details[0].TOTAL_MALE">
                              <div
                                class="action_div text-capitalize actions-icon-btn"
                              >
                                <b-dropdown
                                  toggle-class="btn-icon btn-icon-only"
                                  variant="link"
                                  right
                                >
                                  <span slot="button-content">
                                    <span class="text-info">{{
                                      grade.details[0].TOTAL_MALE.toLocaleString()
                                    }}</span>
                                  </span>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        $bvModal.show('view_male_per_grade');
                                        get_total_candidates(brkdwn.id);
                                      "
                                    >
                                      <span> View </span>
                                    </button>

                                    <button
                                      type="button"
                                      tabindex="1"
                                      class="dropdown-item"
                                    >
                                      <span> Export to excel</span>
                                    </button>
                                  </div>
                                </b-dropdown>
                              </div>
                            </span>
                            <span class="text-center" v-else>-</span>
                          </td>
                          <td>
                            <span v-if="grade.details[0].TOTAL_FEMALE">
                              <div
                                class="action_div text-capitalize actions-icon-btn"
                              >
                                <b-dropdown
                                  toggle-class="btn-icon btn-icon-only"
                                  variant="link"
                                  right
                                >
                                  <span slot="button-content">
                                    <span class="text-info">{{
                                      grade.details[0].TOTAL_FEMALE.toLocaleString()
                                    }}</span>
                                  </span>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        $bvModal.show('view_female_per_grade');
                                        get_total_candidates(brkdwn.id);
                                      "
                                    >
                                      <span> View </span>
                                    </button>

                                    <button
                                      type="button"
                                      tabindex="1"
                                      class="dropdown-item"
                                    >
                                      <span> Export to excel</span>
                                    </button>
                                  </div>
                                </b-dropdown>
                              </div>
                            </span>
                            <span class="text-center" v-else>-</span>
                          </td>
                          <td class="text-center">
                            <span v-if="grade.details[0].TOTAL">
                              <div
                                class="action_div text-capitalize actions-icon-btn"
                              >
                                <b-dropdown
                                  toggle-class="btn-icon btn-icon-only"
                                  variant="link"
                                  right
                                >
                                  <span slot="button-content">
                                    <span class="text-info">{{
                                      grade.details[0].TOTAL
                                    }}</span>
                                  </span>
                                  <div>
                                    <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"
                                      @click="
                                        $bvModal.show('view_total_per_grade');
                                        get_total_candidates(brkdwn.id);
                                      "
                                    >
                                      <span> View </span>
                                    </button>

                                    <button
                                      type="button"
                                      tabindex="1"
                                      class="dropdown-item"
                                    >
                                      <span> Export to excel</span>
                                    </button>
                                  </div>
                                </b-dropdown>
                              </div>
                            </span>
                            <span class="text-center" v-else>-</span>
                          </td>
                        </template>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <b-modal
        size="md"
        id="show_total_applicants"
        hide-footer
        :title="'Total Applicants'"
      >
        <TotalApplicants
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="md"
        id="show_total_male_applicants"
        hide-footer
        :title="'Total Male Applicants'"
      >
        <TotalMaleApplicants
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="md"
        id="show_total_female_applicants"
        hide-footer
        :title="'Total Female Applicants'"
      >
        <TotalFemaleApplicants
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="show_total_candidates_qualified_for_cert"
        hide-footer
        :title="'Total Candidates Qualified For Candidates'"
      >
        <QualifiedForCertificate
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="show_total_male_candidates_qualified_for_cert"
        hide-footer
        :title="'Total Male Candidates Qualified For Certificate '"
      >
        <MaleQualifiedForCertificate
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="show_total_female_candidates_qualified_for_cert"
        hide-footer
        :title="'Total Female Candidates Qualified For Certificate '"
      >
        <FemaleQualifiedForCertificate
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="show_total_non_qualified_candidates"
        hide-footer
        :title="'Total Candidates Not Qualified For Certificate '"
      >
        <NotQualifiedForCertificate
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="show_total_male_non_qualified_candidates"
        hide-footer
        :title="'Total Male Candidates Not Qualified For Certificate '"
      >
        <MaleNotQualifiedForCertificate
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="show_total_female_non_qualified_candidates"
        hide-footer
        :title="'Total Female Candidates Not Qualified For Certificate '"
      >
        <FemaleNotQualifiedForCertificate
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="show_total_candidates_result"
        hide-footer
        :title="'Total Candidates For Results '"
      >
        <CandidateResult
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="show_total_male_candidates_result"
        hide-footer
        :title="'Total Male Candidates For Results '"
      >
        <CandidateResultForMale
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="show_total_female_candidates_result"
        hide-footer
        :title="'Total Female Candidates For Results '"
      >
        <CandidateResultForFemale
          :my_modal="this.$bvModal"
          :subject_id="subj_id"
          :sess_id="session_id"
        />
      </b-modal>
      <b-modal
        size="lg"
        id="view_male_per_grade"
        hide-footer
        :title="'View Male Candidates Per Grade'"
      >
        <ViewMalePerGrade :my_modal="this.$bvModal" sess_id="" />
      </b-modal>
      <b-modal
        size="lg"
        id="view_female_per_grade"
        hide-footer
        :title="'View Female Candidates Per Grade'"
      >
        <ViewFemalePerPerGrade :my_modal="this.$bvModal" sess_id="" />
      </b-modal>
      <b-modal
        size="lg"
        id="view_total_per_grade"
        hide-footer
        :title="'View Total Candidates Per Grade'"
      >
        <ViewTotalPerGrade :my_modal="this.$bvModal" sess_id="" />
      </b-modal>
    </div>
  </transition>
</template>

<script>
import Main from "@/Layout/Wrappers/baseLayout";
import PageTitle from "@/Layout/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Tabs from "vue-tabs-with-active-line";
import VueElementLoading from "vue-element-loading";

import BarChat from "../../../Charts/chart";
import TotalCandidates from "./Partials/TotalCandidates";
import ViewMalePerGrade from "./Partials/ViewMalePerGrade";
import ViewFemalePerPerGrade from "./Partials/ViewFemalePerPerGrade";
import ViewTotalPerGrade from "./Partials/ViewTotalPerGrade";
import TotalApplicants from "./Partials/TotalApplicants";
import TotalMaleApplicants from "./Partials/TotalMaleApplicants";
import TotalFemaleApplicants from "./Partials/TotalFemaleApplicants";
import QualifiedForCertificate from "./Partials/QualifiedForCertificate";
import MaleQualifiedForCertificate from "./Partials/MaleQualifiedForCertificate";
import FemaleQualifiedForCertificate from "./Partials/FemaleQualifiedForCertificate";
import NotQualifiedForCertificate from "./Partials/NotQualifiedForCertificate";
import MaleNotQualifiedForCertificate from "./Partials/MaleNotQualifiedForCertificate";
import FemaleNotQualifiedForCertificate from "./Partials/FemaleNotQualifiedForCertificate";
import CandidateResult from "./Partials/CandidateResult";
import CandidateResultForMale from "./Partials/CandidateResultForMale";
import CandidateResultForFemale from "./Partials/CandidateResultForFemale";

const TABS = [
  {
    title: '<i class="badge badge-pill badge-primary">1</i>  Bece Result',
    value: "tab1",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary">2</i> ece Result',
    value: "tab2",
    disabled: false,
  },
];
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faSearch,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faSearch
);
export default {
  props: {
    election: Object,
  },
  components: {
    PageTitle,
    "font-awesome-icon": FontAwesomeIcon,
    Tabs,
    BarChat,
    VueElementLoading,
    TotalCandidates,
    ViewTotalPerGrade,
    ViewMalePerGrade,
    ViewFemalePerPerGrade,
    TotalApplicants,
    TotalMaleApplicants,
    TotalFemaleApplicants,
    QualifiedForCertificate,
    MaleQualifiedForCertificate,
    FemaleQualifiedForCertificate,
    NotQualifiedForCertificate,
    MaleNotQualifiedForCertificate,
    FemaleNotQualifiedForCertificate,
    CandidateResult,
    CandidateResultForMale,
    CandidateResultForFemale,
  },

  data: () => ({
    heading: "Details",
    subheading: ".",
    icon: "fa fa-list-ul icon-gradient bg-tempting-azure",
    tabs: TABS,
    currentTab: "tab1",
    sessions: { data: [] },
    filters: {
      class_id: "",
      session_id: "",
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
    chatComponentKey: 0,
    loading: false,
    certLoading: false,
    allApplicantLoading: false,
    resultLoading: false,
    breakdwonLoading: false,
    total_students: 0,
    total_male: 0,
    total_female: 0,
    bece_breakdown: 0,
    bece_grades: {},
    total_result: 0,
    total_male_result: 0,
    total_female_result: 0,
    subj_id: "",
    session_id: "",
  }),

  methods: {
    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (tab == "2") {
        this.currentTab = newTab;
      }
    },

    getAllSessions(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : route("core.structure.calendar.session.paginated");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.sessions = res.data.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },

    getChatData(school_type_id = null, school_category = null, user_data) {
      // this.filters.session_term_id = this.$page.props.active_session.id
      this.loading = true;
      axios
        .get(
          route("datacollection.admin.bece_result.get_bece_result_analytics", {
            sess_id: this.filters.session_id,
          })
        )
        .then((res) => {
          this.chartdata.labels = res.data.data.LGA;
          this.chartdata.datasets[1].label = "MALE";
          this.chartdata.datasets[1].data = res.data.data.MALE;
          this.chartdata.datasets[0].label = "FEMALE";
          this.chartdata.datasets[0].data = res.data.data.FEMALE;
          // this.chartdata.datasets[0].label = "TOTAL";
          // this.chartdata.datasets[0].data = res.data.data.TOTAL;
          this.total_students = res.data.total_reg;
          this.total_female = res.data.total_reg_female;
          this.total_male = res.data.total_reg_male;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
          this.chatComponentKey += 1;
        });
    },

    get_bece_result_breakdown(
      school_type_id = null,
      school_category = null,
      user_data
    ) {
      this.breakdwonLoading = true;
      axios
        .get(
          route("datacollection.admin.bece_result.get_bece_result_breakdown", {
            sess_id: this.filters.session_id,
          })
        )
        .then((res) => {
          this.bece_breakdown = res.data.data;
          this.bece_grades = this.bece_breakdown[0].subject_info;
        })
        .catch((err) => {})
        .finally(() => {
          this.breakdwonLoading = false;
          this.chatComponentKey1 += 1;
        });
    },

    get_bece_result(school_type_id = null, school_category = null, user_data) {
      this.resultLoading = true;
      axios
        .get(
          route("datacollection.admin.bece_result.get_bece_result", {
            sess_id: this.filters.session_id,
          })
        )
        .then((res) => {
          this.bece_result_count = res.data.data;
          this.total_result = this.bece_result_count[0].TOTAL_RESULT;
          this.total_male_result = this.bece_result_count[0].MALE_RESULT;
          this.total_female_result = this.bece_result_count[0].FEMALE_RESULT;
        })
        .catch((err) => {})
        .finally(() => {
          this.resultLoading = false;
          this.chatComponentKey1 += 1;
        });
    },

    getStudentQualifiedForResult(
      school_type_id = null,
      school_category = null,
      user_data
    ) {
      axios
        .get(
          route("datacollection.admin.bece_result.get_qualified_student", {
            sess_id: this.filters.session_id,
          })
        )
        .then((res) => {})
        .catch((err) => {})
        .finally(() => {});
    },

    get_total_candidates(subject_id) {
      this.subj_id = subject_id;
    },

    get_session_id(session_id) {
      this.session_id = session_id;
    },
  },
  mounted() {
    this.getAllSessions();
    this.getChatData();
    this.filters.session_id = this.$page.props.active_session.session_id;
    this.get_bece_result_breakdown();
    this.getStudentQualifiedForResult();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>

<style scoped>
table th,
.table td {
  vertical-align: middle !important;
}

.text-info {
  color: #023cc1 !important;
}

.text-primary {
  color: #0a160b !important;
}

.pointer:hover {
  color: rgb(75, 108, 26);
  cursor: pointer;
  text-decoration: underline;
}

.action_div .dropdown-toggle::after {
  display: none !important;
}
</style>
