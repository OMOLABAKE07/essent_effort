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
                class="card-header-title font-size-lg text-capitalize font-weight-normal"
                style="position: relative !important"
              >
                <i class="header-icon lnr-dice mr-3 text-muted opacity-6"></i>
                Analytical Report
              </div>
            </div>
            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-4 mb-3">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Session Term</span>
                    </div>
                    <select
                      class="form-control custom-select"
                      v-model="filters.session_term_id"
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
                <div
                  class="col-md-4 mb-3"
                  v-if="$page.props.auth.user.user_type_id == 1"
                >
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">School Type</span>
                    </div>
                    <select class="form-control" v-model="school_type_id">
                      <option value="">--Select--</option>
                      <option
                        v-for="sch_typ in school_type"
                        :key="sch_typ.id"
                        :value="sch_typ.id"
                      >
                        {{ sch_typ.type }}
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
                      v-model="filters.school_category"
                    >
                      <option value="">--Choose--</option>
                      <option value="public">Public</option>
                      <option value="aprivate">A.Private</option>
                      <option value="uprivate">U.Private</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-1">
                  <button
                    @click="
                      getChatData(school_type_id, filters.school_category);
                      getClassDistribution(
                        filters.school_category,
                        school_type_id
                      );
                      getChatData(school_type_id, filters.school_category);
                      getLgaClassDistribution();
                    "
                    class="btn btn-success"
                  >
                    Fetch
                  </button>
                </div>
                <div class="col-md-5 col-sm-12">
                  <div class="widget-chart-content">
                    <div class="widget-chart-flex">
                      <div class="row">
                        <div class="col-md-9">
                          <div class="input-group mb-3">
                            <div class="input-group-prepend">
                              <span class="input-group-text" id="basic-addon1">
                                Search User
                              </span>
                            </div>
                            <input
                              type="text"
                              autocomplete="off"
                              class="form-control mb-1"
                              placeholder="User's Name or ID"
                              v-model="filter.user"
                            />
                          </div>
                        </div>

                        <div class="col-md-3 col-12">
                          <b-dropdown
                            no-flip
                            text="Search"
                            class="mb-2 mr-2"
                            variant="primary"
                            style="width: 100%"
                          >
                            <button
                              type="button"
                              tabindex="0"
                              class="dropdown-item"
                              @click="searchUserButton(usertype.id)"
                              width="40%"
                              v-for="usertype in user_types"
                              :key="usertype.id"
                              :value="usertype.id"
                            >
                              {{ usertype.user_type_name }}
                            </button>
                          </b-dropdown>
                        </div>
                      </div>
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
              <div class="card">
                <div class="card-body">
                  <VueElementLoading
                    :active="loading2"
                    spinner="line-scale"
                    color="var(--primary)"
                  />
                  <VueElementLoading
                    :active="downloadLoading"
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
                          <th scope="col">Male</th>
                          <th scope="col">Female</th>
                          <th scope="col">Total</th>
                          <th scope="col">Av. Age</th>
                        </tr>
                      </thead>

                      <tbody class="text-center">
                        <tr
                          v-for="(data, index) in distr_per_class"
                          :key="index"
                        >
                          <th scope="row">{{ data.name }}</th>
                          <td class="text-info">
                            <span>
                              {{
                                data.details && data.details["total_male"]
                                  ? data.details["total_male"].toLocaleString()
                                  : "-"
                              }}
                            </span>
                            &nbsp;
                            <i
                              v-if="data.details && data.details['total_male']"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.id;
                                gender = 'male';
                                lga_id = 'none';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                sch_type = school_type_id;
                              "
                              class="fa fa-download text-success pointer"
                            >
                            </i>
                          </td>
                          <td class="text-info">
                            <span>
                              {{
                                data.details && data.details["total_female"]
                                  ? data.details[
                                      "total_female"
                                    ].toLocaleString()
                                  : "-"
                              }}
                            </span>
                            &nbsp;
                            <i
                              v-if="
                                data.details && data.details['total_female']
                              "
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.id;
                                gender = 'female';
                                lga_id = 'none';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                sch_type = school_type_id;
                              "
                              class="fa fa-download text-success pointer"
                            >
                            </i>
                          </td>
                          <td class="text-primary">
                            <span>
                              {{
                                data.details && data.details["total"]
                                  ? data.details["total"].toLocaleString()
                                  : "-"
                              }}
                            </span>
                            &nbsp;
                            <i
                              v-if="data.details && data.details['total']"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.id;
                                gender = 'total';
                                lga_id = 'none';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                sch_type = school_type_id;
                              "
                              class="fa fa-download text-success pointer"
                            >
                            </i>
                          </td>
                          <td class="text-info font-weight-bold">
                            {{
                              data.details["av_age"]
                                ? data.details["av_age"].toLocaleString()
                                : "-"
                            }}
                          </td>
                        </tr>
                        <tr>
                          <th>Total</th>
                          <th>{{ maleTotal.toLocaleString() }}</th>
                          <th>{{ femaleTotal.toLocaleString() }}</th>
                          <th>{{ absTotal.toLocaleString() }}</th>
                          <th></th>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="mt-4 card">
            <VueElementLoading
              :active="loading3"
              spinner="line-scale"
              color="var(--primary)"
            />
            <VueElementLoading
              :active="downloadLoading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-body table-responsive">
              <table class="table table-striped table-bordered">
                <thead>
                  <tr class="text-center" v-if="distr_per_lga.length">
                    <th style="vertical-align: middle" rowspan="2" scope="col">
                      LG NAME
                    </th>
                    <th
                      v-for="(data2, index) in distr_per_lga[0].class_details"
                      :key="index"
                      colspan="4"
                      scope="col"
                    >
                      {{ data2.name }}
                    </th>

                    <th scope="col" colspan="3">Total</th>
                  </tr>
                  <tr>
                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>

                    <th scope="col">Male</th>
                    <th scope="col">Female</th>
                    <th scope="col">Total</th>
                    <th scope="col">Av. Age</th>
                    <th scope="col">Total Male</th>
                    <th scope="col">Total Female</th>
                    <th scope="col">Lga Total</th>
                  </tr>
                </thead>

                <tbody>
                  <tr v-for="(data, index) in distr_per_lga" :key="index">
                    <th scope="row">{{ data.lg_name }}</th>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[0] &&
                                data.class_details[0].details.total_male
                                  ? data.class_details[0].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  0
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>
                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[0].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[0] &&
                                data.class_details[0].details.total_female
                                  ? data.class_details[0].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  0
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>
                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[0].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[0] &&
                                data.class_details[0].details.total
                                  ? data.class_details[0].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  0
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>
                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[0].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 0)
                        "
                      >
                        {{
                          data.class_details[0] &&
                          data.class_details[0].details.av_age
                            ? data.class_details[0].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[1] &&
                                data.class_details[1].details.total_male
                                  ? data.class_details[1].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  1
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[1].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[1] &&
                                data.class_details[1].details.total_female
                                  ? data.class_details[1].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  1
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[1].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[1] &&
                                data.class_details[1].details.total
                                  ? data.class_details[1].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  1
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>
                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[1].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 1)
                        "
                      >
                        {{
                          data.class_details[1] &&
                          data.class_details[1].details.av_age
                            ? data.class_details[1].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[2] &&
                                data.class_details[2].details.total_male
                                  ? data.class_details[2].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  2
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>
                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[2].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[2] &&
                                data.class_details[2].details.total_female
                                  ? data.class_details[2].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  2
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[2].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[2] &&
                                data.class_details[2].details.total
                                  ? data.class_details[2].details.total
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  2
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[2].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 2)
                        "
                      >
                        {{
                          data.class_details[2] &&
                          data.class_details[2].details.av_age
                            ? data.class_details[2].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[3] &&
                                data.class_details[3].details.total_male
                                  ? data.class_details[3].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  3
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[3].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[3] &&
                                data.class_details[3].details.total_female
                                  ? data.class_details[3].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  3
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[3].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[3] &&
                                data.class_details[3].details.total
                                  ? data.class_details[3].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  3
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[3].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 3)
                        "
                      >
                        {{
                          data.class_details[3] &&
                          data.class_details[3].details.av_age
                            ? data.class_details[3].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[4] &&
                                data.class_details[4].details.total_male
                                  ? data.class_details[4].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  4
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[4].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[4] &&
                                data.class_details[4].details.total_female
                                  ? data.class_details[4].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  4
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[4].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[4] &&
                                data.class_details[4].details.total
                                  ? data.class_details[4].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  4
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[4].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 4)
                        "
                      >
                        {{
                          data.class_details[4] &&
                          data.class_details[4].details.av_age
                            ? data.class_details[4].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[5] &&
                                data.class_details[5].details.total_male
                                  ? data.class_details[5].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  5
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[5].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[5] &&
                                data.class_details[5].details.total_female
                                  ? data.class_details[5].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  5
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[5].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[5] &&
                                data.class_details[5].details.total
                                  ? data.class_details[5].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  5
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[5].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 5)
                        "
                      >
                        {{
                          data.class_details[5] &&
                          data.class_details[5].details.av_age
                            ? data.class_details[5].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[6] &&
                                data.class_details[6].details.total_male
                                  ? data.class_details[6].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  6
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[6].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[6] &&
                                data.class_details[6].details.total_female
                                  ? data.class_details[6].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  6
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[6].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[6] &&
                                data.class_details[6].details.total
                                  ? data.class_details[6].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  6
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[6].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 6)
                        "
                      >
                        {{
                          data.class_details[6] &&
                          data.class_details[6].details.av_age
                            ? data.class_details[6].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[7] &&
                                data.class_details[7].details.total_male
                                  ? data.class_details[7].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  7
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[7].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[7] &&
                                data.class_details[7].details.total_female
                                  ? data.class_details[7].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  7
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[7].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[7] &&
                                data.class_details[7].details.total
                                  ? data.class_details[7].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  7
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[7].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 7)
                        "
                      >
                        {{
                          data.class_details[7] &&
                          data.class_details[7].details.av_age
                            ? data.class_details[7].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[8] &&
                                data.class_details[8].details.total_male
                                  ? data.class_details[8].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  8
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[8].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[8] &&
                                data.class_details[8].details.total_female
                                  ? data.class_details[8].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  8
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[8].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[8] &&
                                data.class_details[8].details.total
                                  ? data.class_details[8].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  8
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[8].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 8)
                        "
                      >
                        {{
                          data.class_details[8] &&
                          data.class_details[8].details.av_age
                            ? data.class_details[8].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[9] &&
                                data.class_details[9].details.total_male
                                  ? data.class_details[9].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  9
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[9].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[9] &&
                                data.class_details[9].details.total_female
                                  ? data.class_details[9].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  9
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[9].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[9] &&
                                data.class_details[9].details.total
                                  ? data.class_details[9].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  9
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[9].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(data, 'average', 9)
                        "
                      >
                        {{
                          data.class_details[9] &&
                          data.class_details[9].details.av_age
                            ? data.class_details[9].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[10] &&
                                data.class_details[10].details.total_male
                                  ? data.class_details[10].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  10
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[10].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[10] &&
                                data.class_details[10].details.total_female
                                  ? data.class_details[10].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  10
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[10].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[10] &&
                                data.class_details[10].details.total
                                  ? data.class_details[10].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  10
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[10].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(
                            data,
                            'average',
                            10
                          )
                        "
                      >
                        {{
                          data.class_details[10] &&
                          data.class_details[10].details.av_age
                            ? data.class_details[10].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[11] &&
                                data.class_details[11].details.total_male
                                  ? data.class_details[11].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  11
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[11].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[11] &&
                                data.class_details[11].details.total_female
                                  ? data.class_details[11].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  11
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[11].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[11] &&
                                data.class_details[11].details.total
                                  ? data.class_details[11].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  11
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[11].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(
                            data,
                            'average',
                            11
                          )
                        "
                      >
                        {{
                          data.class_details[11] &&
                          data.class_details[11].details.av_age
                            ? data.class_details[11].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[12] &&
                                data.class_details[12].details.total_male
                                  ? data.class_details[12].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  12
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[12].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[12] &&
                                data.class_details[12].details.total_female
                                  ? data.class_details[12].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  12
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[12].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[12] &&
                                data.class_details[12].details.total
                                  ? data.class_details[12].details.total
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  12
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[12].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(
                            data,
                            'average',
                            12
                          )
                        "
                      >
                        {{
                          data.class_details[12] &&
                          data.class_details[12].details.av_age
                            ? data.class_details[12].details.av_age
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[13] &&
                                data.class_details[13].details.total_male
                                  ? data.class_details[13].details.total_male.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  13
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[13].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[13] &&
                                data.class_details[13].details.total_female
                                  ? data.class_details[13].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  13
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[13].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[13] &&
                                data.class_details[13].details.total
                                  ? data.class_details[13].details.total
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  13
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[13].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(
                            data,
                            'average',
                            13
                          )
                        "
                      >
                        {{
                          data.class_details[13] &&
                          data.class_details[13].details.av_age
                            ? data.class_details[13].details.av_age
                            : "-"
                        }}
                      </span>
                    </td>

                    <td class="text-info" scope="row">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[14] &&
                                data.class_details[14].details.total_male
                                  ? data.class_details[14].details.total_male
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'male',
                                  14
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[14].id;
                                gender = 'male';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[14] &&
                                data.class_details[14].details.total_female
                                  ? data.class_details[14].details.total_female.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'female',
                                  14
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[14].id;
                                gender = 'female';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-primary">
                      <div class="action_div text-capitalize actions-icon-btn">
                        <b-dropdown
                          toggle-class="btn-icon btn-icon-only"
                          variant="link"
                          right
                        >
                          <span slot="button-content">
                            <span class="pointer">
                              {{
                                data.class_details[14] &&
                                data.class_details[14].details.total
                                  ? data.class_details[14].details.total.toLocaleString()
                                  : "-"
                              }}
                            </span>
                          </span>
                          <div>
                            <button
                              type="button"
                              tabindex="0"
                              @click="
                                setCurrentLearnerAnalyticsBySchool(
                                  data,
                                  'total',
                                  14
                                )
                              "
                              class="dropdown-item"
                            >
                              <span> View Breakdown</span>
                            </button>

                            <button
                              type="button"
                              tabindex="1"
                              class="dropdown-item"
                              @click.prevent="
                                $bvModal.show('show_data');
                                id = data.class_details[14].id;
                                gender = 'total';
                                session = filters.session_term_id;
                                sch_category = filters.school_category;
                                lga_id = data.lga_id;
                              "
                            >
                              <span> Download as excel </span>
                            </button>
                          </div>
                        </b-dropdown>
                      </div>
                    </td>

                    <td class="text-info vertical_align">
                      <span
                        class="pointer"
                        @click="
                          setCurrentLearnerAnalyticsBySchool(
                            data,
                            'average',
                            14
                          )
                        "
                      >
                        {{
                          data.class_details[14] &&
                          data.class_details[14].details.av_age
                            ? data.class_details[14].details.av_age.toLocaleString()
                            : "-"
                        }}
                      </span>
                    </td>
                    <td class="text-info">
                      <strong
                        class="pointer"
                        @click.prevent="
                          $bvModal.show('total-school-breakdown');
                          gender = 'total_male';
                          session = filters.session_term_id;
                          sch_category = filters.school_category;
                          lga_id = data.lga_id;
                          setData(data, 'Male');
                        "
                      >
                        {{
                          (
                            (data.class_details[0].details.total_male
                              ? data.class_details[0].details.total_male
                              : 0) +
                            (data.class_details[1].details.total_male
                              ? data.class_details[1].details.total_male
                              : 0) +
                            (data.class_details[2].details.total_male
                              ? data.class_details[2].details.total_male
                              : 0) +
                            (data.class_details[3].details.total_male
                              ? data.class_details[3].details.total_male
                              : 0) +
                            (data.class_details[4].details.total_male
                              ? data.class_details[4].details.total_male
                              : 0) +
                            (data.class_details[5].details.total_male
                              ? data.class_details[5].details.total_male
                              : 0) +
                            (data.class_details[6].details.total_male
                              ? data.class_details[6].details.total_male
                              : 0) +
                            (data.class_details[7].details.total_male
                              ? data.class_details[7].details.total_male
                              : 0) +
                            (data.class_details[8].details.total_male
                              ? data.class_details[8].details.total_male
                              : 0) +
                            (data.class_details[9].details.total_male
                              ? data.class_details[9].details.total_male
                              : 0) +
                            (data.class_details[10].details.total_male
                              ? data.class_details[10].details.total_male
                              : 0) +
                            (data.class_details[11].details.total_male
                              ? data.class_details[11].details.total_male
                              : 0) +
                            (data.class_details[12].details.total_male
                              ? data.class_details[12].details.total_male
                              : 0) +
                            (data.class_details[13].details.total_male
                              ? data.class_details[13].details.total_male
                              : 0) +
                            (data.class_details[14].details.total_male
                              ? data.class_details[13].details.total_male
                              : 0)
                          ).toLocaleString()
                        }}
                      </strong>
                    </td>
                    <td class="text-info">
                      <strong
                        class="pointer"
                        @click.prevent="
                          $bvModal.show('total-school-breakdown');
                          gender = 'total_female';
                          session = filters.session_term_id;
                          sch_category = filters.school_category;
                          lga_id = data.lga_id;
                          setData(data, 'Female');
                        "
                      >
                        {{
                          (
                            (data.class_details[0].details.total_female
                              ? data.class_details[0].details.total_female
                              : 0) +
                            (data.class_details[1].details.total_female
                              ? data.class_details[1].details.total_female
                              : 0) +
                            (data.class_details[2].details.total_female
                              ? data.class_details[2].details.total_female
                              : 0) +
                            (data.class_details[3].details.total_female
                              ? data.class_details[3].details.total_female
                              : 0) +
                            (data.class_details[4].details.total_female
                              ? data.class_details[4].details.total_female
                              : 0) +
                            (data.class_details[5].details.total_female
                              ? data.class_details[5].details.total_female
                              : 0) +
                            (data.class_details[6].details.total_female
                              ? data.class_details[6].details.total_female
                              : 0) +
                            (data.class_details[7].details.total_female
                              ? data.class_details[7].details.total_female
                              : 0) +
                            (data.class_details[8].details.total_female
                              ? data.class_details[8].details.total_female
                              : 0) +
                            (data.class_details[9].details.total_female
                              ? data.class_details[9].details.total_female
                              : 0) +
                            (data.class_details[10].details.total_female
                              ? data.class_details[10].details.total_female
                              : 0) +
                            (data.class_details[11].details.total_female
                              ? data.class_details[11].details.total_female
                              : 0) +
                            (data.class_details[12].details.total_female
                              ? data.class_details[12].details.total_female
                              : 0) +
                            (data.class_details[13].details.total_female
                              ? data.class_details[13].details.total_female
                              : 0) +
                            (data.class_details[14].details.total_female
                              ? data.class_details[13].details.total_female
                              : 0)
                          ).toLocaleString()
                        }}
                      </strong>
                    </td>

                    <td class="text-info">
                      <strong
                        class="pointer"
                        @click.prevent="
                          $bvModal.show('total-school-breakdown');
                          gender = 'total';
                          session = filters.session_term_id;
                          sch_category = filters.school_category;
                          lga_id = data.lga_id;
                          setData(data, '');
                        "
                      >
                        {{
                          (
                            (data.class_details[0].details.total
                              ? data.class_details[0].details.total
                              : 0) +
                            (data.class_details[1].details.total
                              ? data.class_details[1].details.total
                              : 0) +
                            (data.class_details[2].details.total
                              ? data.class_details[2].details.total
                              : 0) +
                            (data.class_details[3].details.total
                              ? data.class_details[3].details.total
                              : 0) +
                            (data.class_details[4].details.total
                              ? data.class_details[4].details.total
                              : 0) +
                            (data.class_details[5].details.total
                              ? data.class_details[5].details.total
                              : 0) +
                            (data.class_details[6].details.total
                              ? data.class_details[6].details.total
                              : 0) +
                            (data.class_details[7].details.total
                              ? data.class_details[7].details.total
                              : 0) +
                            (data.class_details[8].details.total
                              ? data.class_details[8].details.total
                              : 0) +
                            (data.class_details[9].details.total
                              ? data.class_details[9].details.total
                              : 0) +
                            (data.class_details[10].details.total
                              ? data.class_details[10].details.total
                              : 0) +
                            (data.class_details[11].details.total
                              ? data.class_details[11].details.total
                              : 0) +
                            (data.class_details[12].details.total
                              ? data.class_details[12].details.total
                              : 0) +
                            (data.class_details[13].details.total
                              ? data.class_details[13].details.total
                              : 0) +
                            (data.class_details[14].details.total
                              ? data.class_details[13].details.total
                              : 0)
                          ).toLocaleString()
                        }}
                      </strong>
                    </td>
                  </tr>
                  <tr>
                    <th>Total</th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[0].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[0].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[0].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[0].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[1].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[1].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[1].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[1].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[2].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[2].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[2].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[2].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[3].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[3].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[3].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[3].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[4].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[4].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[4].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[4].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[5].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[5].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[5].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[5].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[6].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[6].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[6].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[6].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[7].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[7].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[7].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[7].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[8].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[8].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[8].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[8].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[9].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[9].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[9].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[9].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[10].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[10].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[10].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[10].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[11].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[11].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[11].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[11].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[12].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[12].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[12].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[12].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[13].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[13].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[13].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[13].av_age }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[14].total_male.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[14].total_female.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[14].total.toLocaleString() }}
                    </th>
                    <th class="text-info vertical_align">
                      {{ dist_per_classes[14].av_age }}
                    </th>
                  </tr>
                </tbody>
              </table>
            </div>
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
      <SchoolBreakDown :my_modal="this.$bvModal" :currentData="currentData" />
    </b-modal>

    <b-modal id="total-school-breakdown" size="lg" hide-footer>
      <template v-slot:modal-title>
        <b class="text-capitalize">Total {{ currentData.gender }}</b> Learners
        breakdown by school in <b>{{ currentData.data.lg_name }}</b> L.G.A
      </template>
      <totalSchoolBreakDown
        :my_modal="this.$bvModal"
        :lga_id="lga_id"
        :sch_category="sch_category"
        :session="session"
        :gender="gender"
        :currentData="currentData"
      />
    </b-modal>

    <b-modal
      id="show_student_search"
      hide-footer
      :title="'Student\'s Search Result'"
    >
      <showStudentSearch
        :my_modal="this.$bvModal"
        :searchFilter="filter"
        :searchType="userSelected"
      />
    </b-modal>

    <b-modal
      id="show_teachers_search"
      hide-footer
      :title="'Teacher\'s Search Result'"
    >
      <showTeacherSearch
        :my_modal="this.$bvModal"
        :searchFilter="filter"
        :searchType="userSelected"
      />
    </b-modal>

    <b-modal
      id="show_data"
      size="lg"
      hide-footer
      :title="'Download in Batches'"
    >
      <showData
        :my_modal="this.$bvModal"
        :id="id"
        :gender="gender"
        :session="session"
        :lga_id="lga_id"
        :sch_category="sch_category"
        :sch_type="sch_type"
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
import SchoolBreakDown from "./SchoolBreakDown";
import showTeacherSearch from "./showTeacherSearch";
import showStudentSearch from "./showStudentSearch";
import showData from "./Partials/showPaginatedData";
import totalSchoolBreakDown from "./Partials/totalSchoolBreakDown";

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
  components: {
    PageTitle,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    "v-select": vSelect,
    VueElementLoading,
    vueEasyPrint,
    BarChat,
    ToggleButton,
    SchoolBreakDown,
    showData,
    showTeacherSearch,
    showStudentSearch,
    totalSchoolBreakDown,
  },
  data() {
    return {
      session_term: {},
      student_analytics: [],
      heading: "Student General Report",
      subheading: ".",
      icon: "pe-7s-user icon-gradient bg-tempting-azure",
      registrations: { data: [] },
      user_types: {},
      school_type: {},
      schType: {},
      schools: [],
      filters: {},
      loading1: false,
      loading2: false,
      loading3: false,
      downloadLoading: false,
      sts: false,
      getClassesLoading: false,
      lgas: "",
      counts: {},
      school_programmes: {},
      chatComponentKey: 0,
      school_type: {},
      school_type_id: "",
      school_category: "",
      distr_per_class: {},
      distr_per_lga: {},
      currentData: {},
      absTotal: 0,
      femaleTotal: 0,
      maleTotal: 0,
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
      user_types: {},
      search_type: "",
      user_type: "",
      users: [],
      filter: {
        user: "",
      },
      userSelected: "",
      lgaTotal: 0,
      gender: "",
      id: "",
      session: "",
      lga_id: "",
      sch_category: "",
      sch_type: "",
      dist_per_classes: {},
    };
  },
  methods: {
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
    getSchoolProgrammes() {
      let url = this.route("api.school_programme", {
        school_id: this.filters.school_id,
      });
      axios.get(url).then((res) => {
        this.school_programmes = res.data.data;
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
    getChatData(school_type_id = null, school_category = null) {
      if (school_category != null) {
        school_category = this.filters.school_category;
      }
      this.loading1 = true;
      axios
        .get(
          route("datacollection.admin.student.get_analytics", {
            school_type_id: this.school_type_id,
            school_category: school_category,
            session: this.filters.session_term_id,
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
        })
        .catch((err) => {})
        .finally(() => {
          this.loading1 = false;
          this.chatComponentKey += 1;
        });
    },
    getClassDistribution() {
      // alert(this.filters.school_category)
      this.loading2 = true;
      axios
        .get(
          route("datacollection.admin.student.studentPerClassAnalytics", {
            school_type_id: this.school_type_id,
            school_category: this.filters.school_category,
            session: this.filters.session_term_id,
          })
        )
        .then((res) => {
          this.distr_per_class = res.data.data;
          this.maleTotal = this.distr_per_class
            .filter((el) => el.details != false)
            .map((el) => el.details.total_male)
            .reduce((ac, val) => {
              return val + ac;
            }, 0);

          this.femaleTotal = this.distr_per_class
            .filter((el) => el.details != false)
            .map((el) => el.details.total_female)
            .reduce((ac, val) => {
              return val + ac;
            }, 0);

          this.absTotal = this.distr_per_class
            .filter((el) => el.details != false)
            .map((el) => el.details.total)
            .reduce((ac, val) => {
              return val + ac;
            }, 0);
        })
        .catch((err) => {})
        .finally(() => {
          this.loading2 = false;
        });
    },
    getLgaClassDistribution() {
      this.loading3 = true;
      axios
        .get(
          route("datacollection.admin.student.studentLgaClassDistribution", {
            // school_type_id : this.school_type_id,
            school_category: this.filters.school_category,
            session: this.filters.session_term_id,
          })
        )
        .then((res) => {
          this.distr_per_lga = res.data.data;
          this.dist_per_classes = res.data.total_per_class;

          // this.lgaTotal =  this.distr_per_lga.filter(el=>el.class_details.details != false)
          // .map(el => el.class_details.details.total)
          // .reduce((ac, val) => {
          //     return   val + ac
          //   },0)
          //   console.log(this.lgaTotal)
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

    setData(data, gender) {
      this.currentData.gender = gender;
      this.currentData.data = data;
    },
    getUserType() {
      this.loading = true;
      axios
        .get(route("core.users.get_user_type"))
        .then((res) => {
          this.user_types = res.data.data.filter((element) => {
            if ([1, 2, 5, 6].every((item) => item != element.id)) return true;
          });
          //  console.log(this.user_types.id);
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
    searchUserButton(id) {
      this.userSelected = id;

      if (this.filter.user == "") {
        this.users = [];
      } else {
        if (id == 4) {
          this.loading = true;
          this.$bvModal.show("show_student_search");
        } else if (id == 3) {
          this.loading = true;
          this.$bvModal.show("show_teachers_search");
        }
      }
    },
    downloadExcel(filter_class_id, filter_gender, lga_id = null) {
      this.downloadLoading = true;
      this.filters.class_id = filter_class_id;
      this.filters.gender = filter_gender;
      this.filters.lga_id = lga_id;

      axios({
        url: "/datacollection/admin/student/download_student_details",
        method: "post",
        data: {
          filters: this.filters,
          // backend_data: this.return_to_backend,
        },
        responseType: "blob",
      }).then((res) => {
        var fileURL = window.URL.createObjectURL(new Blob([res.data]));
        var fileLink = document.createElement("a");

        fileLink.href = fileURL;
        fileLink.setAttribute("download", "student_details.xlsx");
        document.body.appendChild(fileLink);

        fileLink.click();
        this.downloadLoading = false;
      });
    },
    setCurrUser(user) {
      this.users = [];
      this.filter.user = "";
      this.$inertia.visit("/profile/" + user.id);
    },
  },
  computed: {},
  mounted() {
    // console.log(this.currentData.data.lg_name)
    this.getSchoolType();
    //   this.getPaginatedRegistration();
    this.getSessionTerm();
    this.getSchoolType();
    // this.getChatData();
    this.filters.session_term_id = this.$page.props.active_session.id;
    this.getClassDistribution();
    this.getLgaClassDistribution();
    this.getUserType();
    this.getChatData();
  },
  layout: (h, page) => h(Main, [page]),
};
</script>
  
  <style>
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
  