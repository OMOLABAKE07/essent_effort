<template>
  <section id="services" class="section">
    <div class="container" id="app">
      <div class="row align-items-center">
        <div class="col-sm-2">
          <img src="/images/Ogun-State-logo.png" height="150" width="150" />
        </div>
        <div class="col-sm-9 text-center">
          <h3>Ogun State Ministry of Education, Science and Technology</h3>
          <h4>{{ data[0].session_name }} Screening Test Results</h4>
          <!-- <h5>{{$school->school_name}} (Cut-Off Mark:- {{$school->ce_cutoff}})</h5> -->
        </div>
      </div>
      <hr />
      <h4>Result Analytics</h4>
      <div class="row my-3">
        <div class="col">
          <div class="card mb-3 widget-chart widget-chart2 text-left">
            <div class="widget-chart-content">
              <div class="widget-chart-flex">
                <div class="widget-title">
                  <span class="text-primary">Total Applied</span>
                  <span class="widget-numbers text-dark">
                    {{ analytics.tot_apply.toLocaleString() }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Male. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ analytics.tot_apply_male.toLocaleString() }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Female. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ analytics.tot_apply_female.toLocaleString() }}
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
                  <span class="text-primary">Choice One</span>
                  <span class="widget-numbers text-dark">
                    {{ analytics.tot_admitted_without_change.toLocaleString() }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Male. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{
                        analytics.tot_admitted_without_change_male.toLocaleString()
                      }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Female. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{
                        analytics.tot_admitted_without_change_female.toLocaleString()
                      }}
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
                  <span class="text-primary">Change School</span>
                  <span class="widget-numbers text-dark">
                    {{ analytics.tot_admitted_by_change.toLocaleString() }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Male. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{
                        analytics.tot_admitted_by_change_male.toLocaleString()
                      }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Female. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{
                        analytics.tot_admitted_by_change_female.toLocaleString()
                      }}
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
                  <span class="text-primary">Cutoff Mark</span>
                  <span class="widget-numbers text-dark">
                    {{ analytics.total_cutoff ?? 30 }}
                  </span>
                </div>
                <div
                  class="widget-subtitle opacity-7 pl-3"
                  style="border-left: 1px solid black"
                >
                  <span>
                    Quota. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ tot_quota.toLocaleString() }}
                    </span>
                  </span>
                  <br />
                  <span>
                    Admitted. -
                    <span
                      class="ml-3 text-right text-danger"
                      style="font-weight: 500; font-size: 12px"
                    >
                      {{ analytics.tot_admitted.toLocaleString() }}
                    </span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <hr />
      <div class="row">
        <div class="col-sm-12">
          <div class="table-responsive-sm">
            <table class="table table-borderd">
              <thead>
                <tr>
                  <th>#</th>
                  <th>School Name</th>
                  <th>School Code</th>
                  <th>Cut-Off Mark</th>
                  <th>Total Applied</th>
                  <th>Total Passed</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(cut_off, index) in data" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>{{ cut_off.school_name }}</td>
                  <td>{{ cut_off.school_code }}</td>
                  <td>{{ cut_off.cutoff }}</td>
                  <td>{{ cut_off.tot_apply }}</td>
                  <td>{{ cut_off.tot_passed }}</td>
                  <td>
                    <a
                      :href="
                        '/list_result/' +
                        cut_off.admission_id +
                        '/' +
                        cut_off.school_id
                      "
                      target="tabs"
                      >View Result List</a
                    >
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        <div class="col-12">
          <div class="text-right">
            <inertia-link :href="'/'" class="btn btn-primary">
              Back
            </inertia-link>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
export default {
  props: {
    data: Object | Array,
    analytics: Object | Array,
    tot_quota: Number | String,
  },
};
</script>

<style>
</style>
