<template>
  <div>
    <div
      class="card"
      v-if="
        js_result.spa_publish == 'yes' &&
        js_result.head_of_school_publish == 'yes' &&
        (userHasPermission('result.super_admin.view') ||
          result_payment != null ||
          (multiple_result_payment &&
            multiple_result_payment.includes(js_result?.user?.user_id)))
      "
    >
      <!--<div class="card">-->
      <div class="card-header" v-if="type != 'no-header'">
        <div class="card-header-title">Report Sheet</div>
        <button
          class="btn-actions-pane-right btn btn-sm btn-primary"
          @click="printDemo"
        >
          <span class="fa fa-print"></span> Print
        </button>
      </div>
      <vue-easy-print tableShow ref="easyPrint">
        <div class="card-body">
          <div class="row">
            <div class="col-12">
              <PrintHeader />
            </div>
            <div class="col-12 text-center">
              <h4 style="text-decoration: underline">
                {{ js_result.class_name }}
                {{
                  js_result.session_term.session &&
                  js_result.session_term.session.session_name
                }}
                -
                {{
                  js_result.session_term.term &&
                  js_result.session_term.term.term_name
                }}
              </h4>
            </div>
          </div>
          <!-- NEW STudenr Info -->
          <div class="row">
            <div class="col-2">
              <img
                :src="js_result.user && js_result.user.image"
                width="100"
                height="80"
              />
            </div>
            <div class="col-8 pl-md-0 pl-2">
              <div class="row">
                <div class="col-12">
                  <b class="mr-2">SCHOOL DETAILS:</b>
                  {{ js_result.school.school_name }} ({{
                    js_result.school.lga.lganame
                  }}
                  LGA ) {{ "[" + js_result.school.school_code + "]" }}
                </div>
                <div class="col-6">
                  <b class="mr-2">LEARNERS ID:</b
                  >{{ js_result.user && js_result.user.userid }}
                </div>
                <div class="col-6">
                  <b class="mr-2"> ADMISSION NUMBER:</b> xxxxxxxxxxxx
                </div>
                <div class="col-12">
                  <b class="mr-2">LEARNER NAME:</b>
                  {{
                    js_result.user &&
                    js_result.user.lname +
                      " " +
                      js_result.user.fname +
                      " " +
                      js_result.user.mname
                  }}
                </div>
                <div class="col-6">
                  <b class="mr-2">SEX:</b> {{ js_result.user.sex }}
                </div>
                <div class="col-6">
                  <b class="mr-2">DATE of Birth:</b> {{ js_result.user.dob }}
                </div>
              </div>
            </div>
            <div class="col-2">
              <img
                src="https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/dossier/verify/&amp;size=100x100"
                :key="myKey"
                width="100"
                height="80"
              />
            </div>
          </div>
          <!-- END NEW STudenr Info -->
          <!-- Performane in Subject  -->
          <div class="row mt-md-4 mt-2">
            <div class="col-12 text-center">
              <h4 style="text-decoration: underline">
                PERFORMANCE IN SUBJECTS
              </h4>
            </div>
            <div class="col-12">
              <table class="table table-bordered table-sm tb">
                <tr class="tb">
                  <th class="slant-td2 tb promotion" rowspan="2">
                    <span v-if="js_result.promotion_recommendation">
                      <h6><u> Promotion Status</u></h6>
                      <p
                        v-if="
                          js_result.promotion_recommendation == 'not promoted'
                        "
                      >
                        Not promoted, to repeat {{ js_result.class_name }}
                      </p>

                      <div
                        v-if="js_result.promotion_recommendation == 'promoted'"
                      >
                        <p v-if="nextclassname === 'graduated'">Graduated</p>
                        <p v-else>Promoted to {{ nextclassname }}</p>
                      </div>
                    </span>
                    <div>
                      <p class="font-weight-bold">
                        No. of times school opened:
                        {{ current.days == null ? 0 : current.days + " times" }}
                      </p>
                      <p class="font-weight-bold">
                        Total number of times present:
                        {{
                          days_present == 0
                            ? 0
                            : current.days && days_present > current.days
                            ? current.days
                            : days_present + " times"
                        }}
                      </p>
                      <p class="font-weight-bold">
                        Total number of times absent:
                        {{
                          (current.days == null ? 0 : current.days) -
                          (days_present == 0
                            ? 0
                            : current.days && days_present > current.days
                            ? current.days
                            : days_present) +
                          " times"
                        }}
                      </p>
                    </div>
                  </th>
                  <th class="slant-td tb" rowspan="2">
                    <span class="slant">MARKS OBTAINABLE</span>
                  </th>
                  <th
                    class="tb subject-heading text-center"
                    :colspan="
                      js_result.final_result.General.length +
                        js_result.final_group_result.General.length >
                      0
                        ? js_result.final_result.General.length +
                          js_result.final_group_result.General.length
                        : 1
                    "
                  >
                    GENERAL
                  </th>
                  <th
                    class="tb subject-heading text-center"
                    :colspan="
                      js_result.final_result.Business.length +
                        js_result.final_group_result.Business.length >
                      0
                        ? js_result.final_result.Business.length +
                          js_result.final_group_result.Business.length
                        : 1
                    "
                  >
                    BUSINESS
                  </th>
                  <th
                    class="tb subject-heading text-center"
                    :colspan="
                      js_result.final_result.Humanities.length +
                        js_result.final_group_result.Humanities.length >
                      0
                        ? js_result.final_result.Humanities.length +
                          js_result.final_group_result.Humanities.length
                        : 1
                    "
                  >
                    HUMANITIES
                  </th>
                  <th
                    class="tb subject-heading text-center"
                    :colspan="
                      js_result.final_result.Science.length +
                        js_result.final_group_result.Science.length >
                      0
                        ? js_result.final_result.Science.length +
                          js_result.final_group_result.Science.length
                        : 1
                    "
                  >
                    SCIENCE & MATHEMATICS
                  </th>
                  <th
                    class="tb subject-heading text-center"
                    :colspan="
                      js_result.final_result.Technology.length +
                        js_result.final_group_result.Technology.length >
                      0
                        ? js_result.final_result.Technology.length +
                          js_result.final_group_result.Technology.length
                        : 1
                    "
                  >
                    TECHNOLOGY
                  </th>
                  <th
                    class="tb subject-heading text-center"
                    :colspan="
                      js_result.final_result.Elective.length +
                        js_result.final_group_result.Elective.length >
                      0
                        ? js_result.final_result.Elective.length +
                          js_result.final_group_result.Elective.length
                        : 1
                    "
                  >
                    TRADE
                  </th>
                </tr>
                <tr>
                  <template v-if="js_result.final_result.General.length > 0">
                    <th
                      class="slant-td tb"
                      v-for="(gen_sub, idx) in js_result.final_result.General"
                      :key="idx + '_gen_sub'"
                    >
                      <span class="slant subject-name">{{
                        gen_sub.subject.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template
                    v-if="js_result.final_group_result.General.length > 0"
                  >
                    <th
                      class="slant-td tb"
                      v-for="(gen_sub, idx) in js_result.final_group_result
                        .General"
                      :key="idx + '_gen_sub'"
                    >
                      <span class="slant subject-name">{{
                        gen_sub.subject_name
                      }}</span>
                    </th>
                  </template>

                  <template v-else>
                    <th class="slant-td tb">
                      <span class="slant">&nbsp;</span>
                    </th>
                  </template>

                  <template v-if="js_result.final_result.Business.length > 0">
                    <th
                      class="slant-td tb"
                      v-for="(bus_sub, idx) in js_result.final_result.Business"
                      :key="idx + '_bus_sub'"
                    >
                      <span class="slant subject-name">{{
                        bus_sub.subject.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Business.length > 0"
                  >
                    <th
                      class="slant-td tb"
                      v-for="(gen_sub, idx) in js_result.final_group_result
                        .Business"
                      :key="idx + '_gen_sub'"
                    >
                      <span class="slant subject-name">{{
                        gen_sub.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template v-else>
                    <th class="slant-td tb">
                      <span class="slant">&nbsp;</span>
                    </th>
                  </template>

                  <template v-if="js_result.final_result.Humanities.length > 0">
                    <th
                      class="slant-td tb"
                      v-for="(hum_sub, idx) in js_result.final_result
                        .Humanities"
                      :key="idx + '_hum_sub'"
                    >
                      <span class="slant subject-name">{{
                        hum_sub.subject.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Humanities.length > 0"
                  >
                    <th
                      class="slant-td tb"
                      v-for="(gen_sub, idx) in js_result.final_group_result
                        .Humanities"
                      :key="idx + '_gen_sub'"
                    >
                      <span class="slant subject-name">{{
                        gen_sub.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template v-else>
                    <th class="slant-td tb">
                      <span class="slant">&nbsp;</span>
                    </th>
                  </template>

                  <template v-if="js_result.final_result.Science.length > 0">
                    <th
                      class="slant-td tb"
                      v-for="(sci_sub, idx) in js_result.final_result.Science"
                      :key="idx + '_sci_sub'"
                    >
                      <span class="slant subject-name">{{
                        sci_sub.subject.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Science.length > 0"
                  >
                    <th
                      class="slant-td tb"
                      v-for="(gen_sub, idx) in js_result.final_group_result
                        .Science"
                      :key="idx + '_gen_sub'"
                    >
                      <span class="slant subject-name">{{
                        gen_sub.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template v-else>
                    <th class="slant-td tb">
                      <span class="slant">&nbsp;</span>
                    </th>
                  </template>

                  <template v-if="js_result.final_result.Technology.length > 0">
                    <th
                      class="slant-td tb"
                      v-for="(tech_sub, idx) in js_result.final_result
                        .Technology"
                      :key="idx + '_tech_sub'"
                    >
                      <span class="slant subject-name">{{
                        tech_sub.subject.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Technology.length > 0"
                  >
                    <th
                      class="slant-td tb"
                      v-for="(gen_sub, idx) in js_result.final_group_result
                        .Technology"
                      :key="idx + '_gen_sub'"
                    >
                      <span class="slant subject-name">{{
                        gen_sub.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template v-else>
                    <th class="slant-td tb">
                      <span class="slant">&nbsp;</span>
                    </th>
                  </template>

                  <template v-if="js_result.final_result.Elective.length > 0">
                    <th
                      class="slant-td tb"
                      v-for="(elec_sub, idx) in js_result.final_result.Elective"
                      :key="idx + '_elec_sub'"
                    >
                      <span class="slant subject-name">{{
                        elec_sub.subject.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Elective.length > 0"
                  >
                    <th
                      class="slant-td tb"
                      v-for="(gen_sub, idx) in js_result.final_group_result
                        .Elective"
                      :key="idx + '_gen_sub'"
                    >
                      <span class="slant subject-name">{{
                        gen_sub.subject_name
                      }}</span>
                    </th>
                  </template>
                  <template v-else>
                    <th class="slant-td tb">
                      <span class="slant">&nbsp;</span>
                    </th>
                  </template>
                </tr>
                <!-- <tr>
                  <th class="tb">Attendance (%)</th>
                  <th class="tb"></th>

                  <template v-if="js_result.final_result.General.length > 0">
                    <td
                      class="tb text-center"
                      v-for="(gen_spc, idx) in js_result.final_result.General"
                      :key="idx + '_gen_spc'"
                    >
                      &nbsp;
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb">&nbsp;</td>
                  </template>

                  <template v-if="js_result.final_result.Business.length > 0">
                    <td
                      class="tb text-center"
                      v-for="(bus_spc, idx) in js_result.final_result.Business"
                      :key="idx + '_bus_spc'"
                    >
                      &nbsp;
                    </td>
                  </template>
                  <template v-else>
                    <th class="tb">&nbsp;</th>
                  </template>

                  <template v-if="js_result.final_result.Humanities.length > 0">
                    <th
                      class="tb text-center"
                      v-for="(hum_spc, idx) in js_result.final_result
                        .Humanities"
                      :key="idx + '_hum_spc'"
                    >
                      &nbsp;
                    </th>
                  </template>
                  <template v-else>
                    <th class="tb">&nbsp;</th>
                  </template>

                  <template v-if="js_result.final_result.Science.length > 0">
                    <td
                      class="tb text-center"
                      v-for="(sci_spc, idx) in js_result.final_result.Science"
                      :key="idx + '_sci_spc'"
                    >
                      &nbsp;
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb">&nbsp;</td>
                  </template>

                  <template v-if="js_result.final_result.Technology.length > 0">
                    <td
                      class="tb text-center"
                      v-for="(tech_spc, idx) in js_result.final_result
                        .Technology"
                      :key="idx + '_tech_spc'"
                    ></td>
                  </template>
                  <template v-else>
                    <td class="tb">&nbsp;</td>
                  </template>

                  <template v-if="js_result.final_result.Elective.length > 0">
                    <td
                      class="tb text-center"
                      v-for="(elec_spc, idx) in js_result.final_result.Elective"
                      :key="idx + '_elec_spc'"
                    >
                      &nbsp;
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb">&nbsp;</td>
                  </template>
                </tr> -->

                <tr>
                  <th class="tb">Continuous Assessment Scores</th>
                  <th class="tb text-center v-middle">
                    {{ marks_config.ca_max_score }}
                  </th>
                  <template v-if="js_result.final_result.General.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ca, idx) in js_result.final_result.General"
                      :key="idx + '_gen_ca'"
                    >
                      {{ gen_ca.result && gen_ca.result.ca_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.General.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ca, idx) in js_result.final_group_result
                        .General"
                      :key="idx + '_gen_ca'"
                    >
                      {{ gen_ca.ca_total }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>

                  <template v-if="js_result.final_result.Business.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(bus_ca, idx) in js_result.final_result.Business"
                      :key="idx + '_bus_ca'"
                    >
                      {{ bus_ca.result && bus_ca.result.ca_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Business.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ca, idx) in js_result.final_group_result
                        .Business"
                      :key="idx + '_gen_ca'"
                    >
                      {{ gen_ca.ca_total }}
                    </td>
                  </template>
                  <template v-else>
                    <th class="tb text-center v-middle">-</th>
                  </template>

                  <template v-if="js_result.final_result.Humanities.length > 0">
                    <th
                      class="tb text-center v-middle"
                      v-for="(hum_ca, idx) in js_result.final_result.Humanities"
                      :key="idx + '_hum_ca'"
                    >
                      {{ hum_ca.result && hum_ca.result.ca_total }}
                    </th>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Humanities.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ca, idx) in js_result.final_group_result
                        .Humanities"
                      :key="idx + '_gen_ca'"
                    >
                      {{ gen_ca.ca_total }}
                    </td>
                  </template>
                  <template v-else>
                    <th class="tb text-center v-middle">-</th>
                  </template>

                  <template v-if="js_result.final_result.Science.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(sci_ca, idx) in js_result.final_result.Science"
                      :key="idx + '_sci_ca'"
                    >
                      {{ sci_ca.result && sci_ca.result.ca_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Science.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ca, idx) in js_result.final_group_result
                        .Science"
                      :key="idx + '_gen_ca'"
                    >
                      {{ gen_ca.ca_total }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>

                  <template v-if="js_result.final_result.Technology.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(tech_ca, idx) in js_result.final_result
                        .Technology"
                      :key="idx + '_tech_ca'"
                    >
                      {{ tech_ca.result && tech_ca.result.ca_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Technology.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ca, idx) in js_result.final_group_result
                        .Technology"
                      :key="idx + '_gen_ca'"
                    >
                      {{ gen_ca.ca_total }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>

                  <template v-if="js_result.final_result.Elective.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(elec_ca, idx) in js_result.final_result.Elective"
                      :key="idx + '_elec_ca'"
                    >
                      {{ elec_ca.result && elec_ca.result.ca_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Elective.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ca, idx) in js_result.final_group_result
                        .Elective"
                      :key="idx + '_gen_ca'"
                    >
                      {{ gen_ca.ca_total }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>
                </tr>

                <tr>
                  <th class="tb">Exam Scores</th>
                  <th class="tb text-center v-middle">
                    {{ marks_config.exam_max_score }}
                  </th>
                  <template v-if="js_result.final_result.General.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ex, idx18) in js_result.final_result.General"
                      :key="idx18 + '_gen_ex'"
                    >
                      {{ gen_ex.result && gen_ex.result.exam_score }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.General.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ex, idx18) in js_result.final_group_result
                        .General"
                      :key="idx18 + '_gen_ex'"
                    >
                      {{ gen_ex.exam_score }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>

                  <template v-if="js_result.final_result.Business.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(bus_ex, idx17) in js_result.final_result.Business"
                      :key="idx17 + '_bus_ex'"
                    >
                      {{ bus_ex.result && bus_ex.result.exam_score }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Business.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ex, idx18) in js_result.final_group_result
                        .Business"
                      :key="idx18 + '_gen_ex'"
                    >
                      {{ gen_ex.exam_score }}
                    </td>
                  </template>
                  <template v-else>
                    <th class="tb text-center v-middle">-</th>
                  </template>

                  <template v-if="js_result.final_result.Humanities.length > 0">
                    <th
                      class="tb text-center v-middle"
                      v-for="(hum_ex, idx16) in js_result.final_result
                        .Humanities"
                      :key="idx16 + '_hum_ex'"
                    >
                      {{ hum_ex.result && hum_ex.result.exam_score }}
                    </th>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Humanities.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ex, idx18) in js_result.final_group_result
                        .Humanities"
                      :key="idx18 + '_gen_ex'"
                    >
                      {{ gen_ex.exam_score }}
                    </td>
                  </template>
                  <template v-else>
                    <th class="tb text-center v-middle">-</th>
                  </template>

                  <template v-if="js_result.final_result.Science.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(sci_ex, idx15) in js_result.final_result.Science"
                      :key="idx15 + '_sci_ex'"
                    >
                      {{ sci_ex.result && sci_ex.result.exam_score }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Science.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ex, idx18) in js_result.final_group_result
                        .Science"
                      :key="idx18 + '_gen_ex'"
                    >
                      {{ gen_ex.exam_score }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>

                  <template v-if="js_result.final_result.Technology.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(tech_ex, idx14) in js_result.final_result
                        .Technology"
                      :key="idx14 + '_tech_ex'"
                    >
                      {{ tech_ex.result && tech_ex.result.exam_score }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Technology.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ex, idx18) in js_result.final_group_result
                        .Technology"
                      :key="idx18 + '_gen_ex'"
                    >
                      {{ gen_ex.exam_score }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>

                  <template v-if="js_result.final_result.Elective.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(elec_ex, idx13) in js_result.final_result
                        .Elective"
                      :key="idx13 + '_elec_ex'"
                    >
                      {{ elec_ex.result && elec_ex.result.exam_score }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Elective.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_ex, idx18) in js_result.final_group_result
                        .Elective"
                      :key="idx18 + '_gen_ex'"
                    >
                      {{ gen_ex.exam_score }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>
                </tr>

                <tr>
                  <th class="tb">weighted Average</th>
                  <th class="tb text-center v-middle">
                    {{
                      marks_config.exam_max_score + marks_config.ca_max_score
                    }}
                  </th>
                  <template v-if="js_result.final_result.General.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_tot, idx12) in js_result.final_result.General"
                      :key="idx12 + '_gen_tot'"
                    >
                      {{ gen_tot.result && gen_tot.result.overall_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.General.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_tot, idx12) in js_result.final_group_result
                        .General"
                      :key="idx12 + '_gen_tot'"
                    >
                      {{ gen_tot.overall_total }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>

                  <template v-if="js_result.final_result.Business.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(bus_tot, idx11) in js_result.final_result
                        .Business"
                      :key="idx11 + '_bus_tot'"
                    >
                      {{ bus_tot.result && bus_tot.result.overall_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Business.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_tot, idx12) in js_result.final_group_result
                        .Business"
                      :key="idx12 + '_gen_tot'"
                    >
                      {{ gen_tot.overall_total }}
                    </td>
                  </template>
                  <template v-else>
                    <th class="tb text-center v-middle">-</th>
                  </template>

                  <template v-if="js_result.final_result.Humanities.length > 0">
                    <th
                      class="tb text-center v-middle"
                      v-for="(hum_tot, idx10) in js_result.final_result
                        .Humanities"
                      :key="idx10 + '_hum_tot'"
                    >
                      {{ hum_tot.result && hum_tot.result.overall_total }}
                    </th>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Humanities.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_tot, idx12) in js_result.final_group_result
                        .Humanities"
                      :key="idx12 + '_gen_tot'"
                    >
                      {{ gen_tot.overall_total }}
                    </td>
                  </template>
                  <template v-else>
                    <th class="tb text-center v-middle">-</th>
                  </template>

                  <template v-if="js_result.final_result.Science.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(sci_tot, idx9) in js_result.final_result.Science"
                      :key="idx9 + '_sci_tot'"
                    >
                      {{ sci_tot.result && sci_tot.result.overall_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Science.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_tot, idx12) in js_result.final_group_result
                        .Science"
                      :key="idx12 + '_gen_tot'"
                    >
                      {{ gen_tot.overall_total }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>

                  <template v-if="js_result.final_result.Technology.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(tech_tot, idx8) in js_result.final_result
                        .Technology"
                      :key="idx8 + '_tech_tot'"
                    >
                      {{ tech_tot.result && tech_tot.result.overall_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Technology.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_tot, idx12) in js_result.final_group_result
                        .Technology"
                      :key="idx12 + '_gen_tot'"
                    >
                      {{ gen_tot.overall_total }}
                    </td>
                  </template>
                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>

                  <template v-if="js_result.final_result.Elective.length > 0">
                    <td
                      class="tb text-center v-middle"
                      v-for="(elec_tot, idx7) in js_result.final_result
                        .Elective"
                      :key="idx7 + '_elec_tot'"
                    >
                      {{ elec_tot.result && elec_tot.result.overall_total }}
                    </td>
                  </template>
                  <template
                    v-if="js_result.final_group_result.Elective.length > 0"
                  >
                    <td
                      class="tb text-center v-middle"
                      v-for="(gen_tot, idx12) in js_result.final_group_result
                        .Elective"
                      :key="idx12 + '_gen_tot'"
                    >
                      {{ gen_tot.overall_total }}
                    </td>
                  </template>

                  <template v-else>
                    <td class="tb text-center v-middle">-</td>
                  </template>
                </tr>

                <template v-if="js_result.session_term.term_id == 3">
                  <tr class="tb">
                    <td>1st Term score</td>
                    <td class="text-center tb">100</td>
                    <template v-if="js_result.final_result.General.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_result
                          .General"
                        :key="idx18 + '_gen_overall'"
                      >
                        <span>{{
                          gen_ex.result.second_term_score
                            ? roundToWhole(gen_ex.result.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.General.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .General"
                        :key="idx18 + '_gen_overall'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>

                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Business.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(bus_ex, idx17) in js_result.final_result
                          .Business"
                        :key="idx17 + '_bus_overall'"
                      >
                        <span>{{
                          bus_ex.result.first_term_score
                            ? roundToWhole(bus_ex.result.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Business.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Business"
                        :key="idx18 + '_gen_overall'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>

                    <template v-else>
                      <th class="tb text-center v-middle">-</th>
                    </template>

                    <template
                      v-if="js_result.final_result.Humanities.length > 0"
                    >
                      <th
                        class="tb text-center v-middle"
                        v-for="(hum_ex, idx16) in js_result.final_result
                          .Humanities"
                        :key="idx16 + '_hum_overall'"
                      >
                        <span>{{
                          hum_ex.result.first_term_score
                            ? roundToWhole(hum_ex.result.first_term_score)
                            : "-"
                        }}</span>
                      </th>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Humanities.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Humanities"
                        :key="idx18 + '_gen_overall'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <th class="tb text-center v-middle">-</th>
                    </template>

                    <template v-if="js_result.final_result.Science.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(sci_ex, idx15) in js_result.final_result
                          .Science"
                        :key="idx15 + '_sci_overall'"
                      >
                        <span>{{
                          sci_ex.result.first_term_score
                            ? roundToWhole(sci_ex.result.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Science.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Science"
                        :key="idx18 + '_gen_overall'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template
                      v-if="js_result.final_result.Technology.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(tech_ex, idx14) in js_result.final_result
                          .Technology"
                        :key="idx14 + '_tech_overall'"
                      >
                        <span>{{
                          tech_ex.result.first_term_score
                            ? roundToWhole(tech_ex.result.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Technology.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Technology"
                        :key="idx18 + '_gen_overall'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Elective.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(elec_ex, idx13) in js_result.final_result
                          .Elective"
                        :key="idx13 + '_elec_overall'"
                      >
                        <span>{{
                          elec_ex.result.first_term_score
                            ? roundToWhole(elec_ex.result.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Elective.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Elective"
                        :key="idx18 + '_gen_overall'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.first_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>
                  </tr>
                  <tr>
                    <th>2nd Term score</th>
                    <th class="text-center">100</th>
                    <template v-if="js_result.final_result.General.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_result
                          .General"
                        :key="idx18 + '_gen_overall_second'"
                      >
                        <span>{{
                          gen_ex.result.second_term_score
                            ? roundToWhole(gen_ex.result.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.General.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .General"
                        :key="idx18 + '_gen_overall_second'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>

                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Business.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(bus_ex, idx17) in js_result.final_result
                          .Business"
                        :key="idx17 + '_bus_overall_second'"
                      >
                        <span>{{
                          bus_ex.result.second_term_score
                            ? roundToWhole(bus_ex.result.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Business.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Business"
                        :key="idx18 + '_gen_overall_second'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <th class="tb text-center v-middle">-</th>
                    </template>

                    <template
                      v-if="js_result.final_result.Humanities.length > 0"
                    >
                      <th
                        class="tb text-center v-middle"
                        v-for="(hum_ex, idx16) in js_result.final_result
                          .Humanities"
                        :key="idx16 + '_hum_overall_second'"
                      >
                        <span>{{
                          hum_ex.result.second_term_score
                            ? roundToWhole(hum_ex.result.second_term_score)
                            : "-"
                        }}</span>
                      </th>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Humanities.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Humanities"
                        :key="idx18 + '_gen_overall_second'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <th class="tb text-center v-middle">-</th>
                    </template>

                    <template v-if="js_result.final_result.Science.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(sci_ex, idx15) in js_result.final_result
                          .Science"
                        :key="idx15 + '_sci_overall_second'"
                      >
                        <span>{{
                          sci_ex.result.second_term_score
                            ? roundToWhole(sci_ex.result.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Science.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Science"
                        :key="idx18 + '_gen_overall_second'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template
                      v-if="js_result.final_result.Technology.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(tech_ex, idx14) in js_result.final_result
                          .Technology"
                        :key="idx14 + '_tech_overall_second'"
                      >
                        <span>{{
                          tech_ex.result.second_term_score
                            ? roundToWhole(tech_ex.result.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Technology.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Technology"
                        :key="idx18 + '_gen_overall_second'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Elective.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(elec_ex, idx13) in js_result.final_result
                          .Elective"
                        :key="idx13 + '_elec_overall_second'"
                      >
                        <span>{{
                          elec_ex.result.second_term_score
                            ? roundToWhole(elec_ex.result.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Elective.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Elective"
                        :key="idx18 + '_gen_overall_second'"
                      >
                        <span>{{
                          gen_ex.second_term_score
                            ? roundToWhole(gen_ex.second_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>
                  </tr>
                  <tr>
                    <th>3rd Term score</th>
                    <th class="text-center">100</th>
                    <template v-if="js_result.final_result.General.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_result
                          .General"
                        :key="idx18 + '_gen_overall_third'"
                      >
                        <span>{{
                          gen_ex.result.third_term_score
                            ? roundToWhole(gen_ex.result.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.General.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .General"
                        :key="idx18 + '_gen_overall_third'"
                      >
                        <span>{{
                          gen_ex.third_term_score
                            ? roundToWhole(gen_ex.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>

                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Business.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(bus_ex, idx17) in js_result.final_result
                          .Business"
                        :key="idx17 + '_bus_overall_third'"
                      >
                        <span>{{
                          bus_ex.result.third_term_score
                            ? roundToWhole(bus_ex.result.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Business.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Business"
                        :key="idx18 + '_gen_overall_third'"
                      >
                        <span>{{
                          gen_ex.third_term_score
                            ? roundToWhole(gen_ex.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <th class="tb text-center v-middle">-</th>
                    </template>

                    <template
                      v-if="js_result.final_result.Humanities.length > 0"
                    >
                      <th
                        class="tb text-center v-middle"
                        v-for="(hum_ex, idx16) in js_result.final_result
                          .Humanities"
                        :key="idx16 + '_hum_overall_third'"
                      >
                        <span>{{
                          hum_ex.result.third_term_score
                            ? roundToWhole(hum_ex.result.third_term_score)
                            : "-"
                        }}</span>
                      </th>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Humanities.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Humanities"
                        :key="idx18 + '_gen_overall_third'"
                      >
                        <span>{{
                          gen_ex.third_term_score
                            ? roundToWhole(gen_ex.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <th class="tb text-center v-middle">-</th>
                    </template>

                    <template v-if="js_result.final_result.Science.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(sci_ex, idx15) in js_result.final_result
                          .Science"
                        :key="idx15 + '_sci_overall_third'"
                      >
                        <span>{{
                          sci_ex.result.third_term_score
                            ? roundToWhole(sci_ex.result.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Science.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Science"
                        :key="idx18 + '_gen_overall_third'"
                      >
                        <span>{{
                          gen_ex.third_term_score
                            ? roundToWhole(gen_ex.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template
                      v-if="js_result.final_result.Technology.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(tech_ex, idx14) in js_result.final_result
                          .Technology"
                        :key="idx14 + '_tech_overall_third'"
                      >
                        <span>{{
                          tech_ex.result.third_term_score
                            ? roundToWhole(tech_ex.result.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Technology.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Technology"
                        :key="idx18 + '_gen_overall_third'"
                      >
                        <span>{{
                          gen_ex.third_term_score
                            ? roundToWhole(gen_ex.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Elective.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(elec_ex, idx13) in js_result.final_result
                          .Elective"
                        :key="idx13 + '_elec_overall_third'"
                      >
                        <span>{{
                          elec_ex.result.third_term_score
                            ? roundToWhole(elec_ex.result.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Elective.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Elective"
                        :key="idx18 + '_gen_overall_third'"
                      >
                        <span>{{
                          gen_ex.third_term_score
                            ? roundToWhole(gen_ex.third_term_score)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>
                  </tr>
                  <tr>
                    <th>Weighted Annual Score</th>
                    <th class="text-center">100</th>
                    <template v-if="js_result.final_result.General.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_result
                          .General"
                        :key="idx18 + '_gen_overall_weighted'"
                      >
                        <span>{{
                          gen_ex.result.overall_third_term_total
                            ? roundToWhole(
                                gen_ex.result.overall_third_term_total
                              )
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.General.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .General"
                        :key="idx18 + '_gen_overall_weighted'"
                      >
                        <span>{{
                          gen_ex.overall_third_term_total
                            ? roundToWhole(gen_ex.overall_third_term_total)
                            : "-"
                        }}</span>
                      </td>
                    </template>

                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Business.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(bus_ex, idx17) in js_result.final_result
                          .Business"
                        :key="idx17 + '_bus_overall_weighted'"
                      >
                        <span>{{
                          bus_ex.result.overall_third_term_total
                            ? roundToWhole(
                                bus_ex.result.overall_third_term_total
                              )
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Business.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Business"
                        :key="idx18 + '_gen_overall_weighted'"
                      >
                        <span>{{
                          gen_ex.overall_third_term_total
                            ? roundToWhole(gen_ex.overall_third_term_total)
                            : "-"
                        }}</span>
                      </td>
                    </template>

                    <template v-else>
                      <th class="tb text-center v-middle">-</th>
                    </template>

                    <template
                      v-if="js_result.final_result.Humanities.length > 0"
                    >
                      <th
                        class="tb text-center v-middle"
                        v-for="(hum_ex, idx16) in js_result.final_result
                          .Humanities"
                        :key="idx16 + '_hum_overall_weighted'"
                      >
                        <span>{{
                          hum_ex.result.overall_third_term_total
                            ? roundToWhole(
                                hum_ex.result.overall_third_term_total
                              )
                            : "-"
                        }}</span>
                      </th>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Humanities.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Humanities"
                        :key="idx18 + '_gen_overall_weighted'"
                      >
                        <span>{{
                          gen_ex.overall_third_term_total
                            ? roundToWhole(gen_ex.overall_third_term_total)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <th class="tb text-center v-middle">-</th>
                    </template>

                    <template v-if="js_result.final_result.Science.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(sci_ex, idx15) in js_result.final_result
                          .Science"
                        :key="idx15 + '_sci_overall_weighted'"
                      >
                        <span>{{
                          sci_ex.result.overall_third_term_total
                            ? roundToWhole(
                                sci_ex.result.overall_third_term_total
                              )
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Science.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Science"
                        :key="idx18 + '_gen_overall_weighted'"
                      >
                        <span>{{
                          gen_ex.overall_third_term_total
                            ? roundToWhole(gen_ex.overall_third_term_total)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template
                      v-if="js_result.final_result.Technology.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(tech_ex, idx14) in js_result.final_result
                          .Technology"
                        :key="idx14 + '_tech_overall_weighted'"
                      >
                        <span>{{
                          tech_ex.result.overall_third_term_total
                            ? roundToWhole(
                                tech_ex.result.overall_third_term_total
                              )
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Technology.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Technology"
                        :key="idx18 + '_gen_overall_weighted'"
                      >
                        <span>{{
                          gen_ex.overall_third_term_total
                            ? roundToWhole(gen_ex.overall_third_term_total)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Elective.length > 0">
                      <td
                        class="tb text-center v-middle"
                        v-for="(elec_ex, idx13) in js_result.final_result
                          .Elective"
                        :key="idx13 + '_elec_overall_weighted'"
                      >
                        <span>{{
                          elec_ex.result.overall_third_term_total
                            ? roundToWhole(
                                elec_ex.result.overall_third_term_total
                              )
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template
                      v-if="js_result.final_group_result.Elective.length > 0"
                    >
                      <td
                        class="tb text-center v-middle"
                        v-for="(gen_ex, idx18) in js_result.final_group_result
                          .Elective"
                        :key="idx18 + '_gen_overall_weighted'"
                      >
                        <span>{{
                          gen_ex.overall_third_term_total
                            ? roundToWhole(gen_ex.overall_third_term_total)
                            : "-"
                        }}</span>
                      </td>
                    </template>
                    <template v-else>
                      <td class="tb text-center v-middle">-</td>
                    </template>
                  </tr>
                </template>

                <!-- <tr>
                    <th class="tb">Teacher's Signature</th>
                    <th class="tb"></th>
                    <template v-if="js_result.final_result.General.length > 0">
                        <td class="tb text-center v-middle" v-for="(gen_sig, idx1) in js_result.final_result.General" :key="idx1+'_gen_sig'">&nbsp;</td>
                    </template>
                    <template v-else>
                        <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Business.length > 0">
                        <td class="tb text-center v-middle" v-for="(bus_sig, idx2) in js_result.final_result.Business" :key="idx2+'_bus_sig'">&nbsp;</td>
                    </template>
                    <template v-else>
                        <th class="tb text-center v-middle">-</th>
                    </template>


                    <template v-if="js_result.final_result.Humanities.length > 0">
                        <th class="tb text-center v-middle" v-for="(hum_sig, idx3) in js_result.final_result.Humanities" :key="idx3+'_hum_sig'">&nbsp;</th>
                    </template>
                    <template v-else>
                        <th class="tb text-center v-middle">-</th>
                    </template>


                    <template v-if="js_result.final_result.Science.length > 0">
                        <td class="tb text-center v-middle" v-for="(sci_sig, idx4) in js_result.final_result.Science" :key="idx4+'_sci_sig'">&nbsp;</td>
                    </template>
                    <template v-else>
                        <td class="tb text-center v-middle">-</td>
                    </template>


                    <template v-if="js_result.final_result.Technology.length > 0">
                        <td class="tb text-center v-middle" v-for="(tech_sig, idx5) in js_result.final_result.Technology" :key="idx5+'_tech_sig'">&nbsp;</td>
                    </template>
                    <template v-else>
                        <td class="tb text-center v-middle">-</td>
                    </template>

                    <template v-if="js_result.final_result.Elective.length > 0">
                        <td class="tb text-center v-middle" v-for="(elec_sig, idx6) in js_result.final_result.Elective" :key="idx6+'_elec_sig'">&nbsp;</td>
                    </template>
                    <template v-else>
                        <td class="tb text-center v-middle">-</td>
                    </template>
                </tr> -->
              </table>
            </div>
          </div>
          <!-- End of performace in subject  -->
          <div class="row mt-md-3 mt-0">
            <div class="col-12">
              <span
                ><b>Class Teacher's Comment:</b>
                {{ js_result.class_teachers_comment }}</span
              >
            </div>
          </div>
          <div class="row mt-3">
            <div class="col-6">
              <div>
                <h6 class="text-center">SPECIAL REPORTS ON AFFECTIVE DOMAIN</h6>
                <table class="table table-bordered table-sm">
                  <thead>
                    <tr>
                      <th class="tb2"></th>
                      <th class="tb2">1</th>
                      <th class="tb2">2</th>
                      <th class="tb2">3</th>
                      <th class="tb2">4</th>
                      <th class="tb2">5</th>
                    </tr>
                  </thead>
                  <tr v-for="(val, ind) in domains.affective" :key="ind">
                    <th class="tb2">{{ ind }}</th>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 1"></span>
                    </td>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 2"></span>
                    </td>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 3"></span>
                    </td>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 4"></span>
                    </td>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 5"></span>
                    </td>
                  </tr>
                  <tr>
                    <th class="tb2">Total</th>
                    <th class="tb2" colspan="5">Total</th>
                  </tr>
                </table>
              </div>
              <div class="mt-md-4 mt-1">
                <h6 class="text-center">PHYSICAL DEVELOPMENT & HEALTH</h6>
                <table class="table table-border table-sm">
                  <tr class="text-center">
                    <th class="tb2" colspan="2">HEIGHT</th>
                    <th class="tb2" colspan="2">WEIGHT</th>
                    <th class="tb2" rowspan="2" id="Days">
                      No. of Days Absent Due to illness
                    </th>
                    <th class="tb2" rowspan="2" id="Days">Nature of illness</th>
                  </tr>
                  <tr class="text-center">
                    <td class="tb2">
                      Beginning <br />
                      of Term
                    </td>
                    <td class="tb2">
                      End of <br />
                      Term
                    </td>
                    <td class="tb2">
                      Beginning <br />
                      of Term
                    </td>
                    <td class="tb2">
                      End of <br />
                      term
                    </td>
                  </tr>
                  <tr class="text-center">
                    <td class="tb2">m</td>
                    <td class="tb2">m</td>
                    <td class="tb2">kg</td>
                    <td class="tb2">kg</td>
                    <td class="tb2"></td>
                    <td class="tb2"></td>
                  </tr>
                </table>
              </div>
            </div>
            <div class="col-6">
              <h6 class="text-center">REPORT ON PSYCHOMOTOR / SKILLS</h6>
              <div class="col-12">
                <table class="table table-bordered table-sm tb2">
                  <thead>
                    <tr>
                      <th class="tb2"></th>
                      <th class="tb2">1</th>
                      <th class="tb2">2</th>
                      <th class="tb2">3</th>
                      <th class="tb2">4</th>
                      <th class="tb2">5</th>
                    </tr>
                  </thead>
                  <tr v-for="(val, ind) in domains.psychomotor" :key="ind">
                    <th class="tb2">{{ ind }}</th>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 1"></span>
                    </td>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 2"></span>
                    </td>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 3"></span>
                    </td>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 4"></span>
                    </td>
                    <td class="tb2">
                      <span class="fa fa-check" v-if="val == 5"></span>
                    </td>
                  </tr>
                  <tr>
                    <th class="tb2">Total</th>
                    <th class="tb2" colspan="5">Total</th>
                  </tr>
                </table>
              </div>
              <div class="col-12">
                <table class="table table-bordered table-sm tb2">
                  <tr>
                    <td class="tb2"><b>Rating</b></td>
                    <td class="tb2">Excellent</td>
                    <td class="tb2">=</td>
                    <td class="tb2">5</td>
                    <td class="pl tb2">Below Average</td>
                    <td class="tb2">=</td>
                    <td class="tb2">2</td>
                  </tr>
                  <tr>
                    <td class="tb2"></td>
                    <td class="tb2">Good</td>
                    <td class="tb2">=</td>
                    <td class="tb2">4</td>
                    <td class="tb2">Unsatisfactory</td>
                    <td class="tb2">=</td>
                    <td class="tb2">1</td>
                  </tr>
                  <tr>
                    <td class="tb2"></td>
                    <td class="tb2">Average</td>
                    <td class="tb2">=</td>
                    <td class="tb2">3</td>
                    <td class="tb2"></td>
                    <td class="tb2"></td>
                    <td class="tb2"></td>
                  </tr>
                </table>
                <table class="table table-bordered table-sm tb2">
                  <tr>
                    <td class="tb2 font-weight-bold">Summary:-</td>
                    <td class="tb2">Obtainable</td>
                    <td class="tb2">=</td>
                    <td class="tb2">
                      {{
                        (marks_config.ca_max_score +
                          marks_config.exam_max_score) *
                        js_result.subjects_taken
                      }}
                    </td>
                    <td class="tb2"><b>Class Position</b></td>
                    <td class="tb2">=</td>
                    <td class="tb2">
                      {{
                        js_result.session_term.term_id == 3
                          ? js_result.all_term_overall_class_position
                          : js_result.overall_class_position
                      }}
                    </td>
                  </tr>
                  <tr>
                    <td class="tb2"></td>
                    <td class="tb2">Obtained</td>
                    <td class="tb2">=</td>
                    <td class="tb2">
                      {{
                        js_result.session_term.term_id == 3
                          ? js_result.all_term_total_score
                          : js_result.total_score
                      }}
                    </td>
                    <td class="tb2"><b>Percentage</b></td>
                    <td class="tb2">=</td>
                    <td class="tb2">
                      {{
                        js_result.session_term.term_id == 3
                          ? js_result.all_term_percentage
                          : js_result.percentage
                      }}%
                    </td>
                  </tr>
                </table>
              </div>
            </div>
          </div>

          <div class="row d-lg-block d-none">
            <div class="col-12">
              <h6 class="text-center">CLUB, YOUTH ORGANIZATION, ETC.</h6>
              <table class="table table-bordered table-sm">
                <tr class="text-center">
                  <td class="tb2" id="organization">Organization</td>
                  <td class="tb2" id="organization">Office Held</td>
                  <td class="tb2">Significant Contributions</td>
                </tr>
                <tr>
                  <td class="tb2">&nbsp;</td>
                  <td class="tb2">&nbsp;</td>
                  <td class="tb2">&nbsp;</td>
                </tr>
              </table>
            </div>
          </div>

          <div class="row p-0">
            <div class="col-12">
              <table class="table table-borderless">
                <tr class="comment-table">
                  <th style="vertical-align: top" width="20%">
                    Teacher's General Comment:
                  </th>
                  <td style="vertical-align: top">
                    {{ js_result.class_teachers_comment }}
                  </td>
                  <td style="vertical-align: bottom" width="20%">
                    <img
                      :src="class_teacher_signature"
                      width="60"
                      height="30"
                    />
                    <br />Signature:
                  </td>
                </tr>
              </table>
            </div>
          </div>

          <div class="row">
            <div class="col-12">
              <table class="table table-borderless">
                <tr class="comment-table">
                  <th style="vertical-align: top" width="20%">
                    Principal's Remark:
                  </th>
                  <!-- <td style="vertical-align: top;">Lorem ipsum dolor sit amet. Ex nulla quia aut officiis nobis At velit rerum et magni galisum hic earum voluptatum in quia quidem.</td> -->
                  <td style="vertical-align: top">
                    {{ js_result.hos_comment }}
                  </td>
                  <th style="vertical-align: bottom" width="30%">
                    <img :src="school_head_signature" width="60" height="30" />
                    <img :src="js_result.school.stamp" width="60" height="30" />
                    <br />Signature / School Stamp and Date:
                  </th>
                </tr>
              </table>
            </div>
          </div>

          <div class="row mt-2 d-none">
            <div class="col-12">
              <table class="table table-borderless">
                <tr>
                  <th style="vertical-align: bottom" width="20%">
                    Parent's Name:
                  </th>
                  <td style="vertical-align: bottom" width="60%"></td>
                  <th style="vertical-align: bottom" width="10%">Signature:</th>
                  <td style="vertical-align: bottom" width="10%"></td>
                </tr>
              </table>
            </div>
          </div>

          <div class="float-right edutams-wrapper">
            <p style="display: inline">Powered by &nbsp; &nbsp; &nbsp;</p>
            <!-- <img :src="'/images/tams-logo-png.png'"  alt /> -->
            <a href="https://edutams.net" target="tabs">
              <img
                :src="'/images/tams@2x.png'"
                alt
                style="height: 30px"
                class="rounded-circle img-fluid edutams"
              />
            </a>
          </div>
        </div>
      </vue-easy-print>
    </div>

    <div
      class="row"
      v-if="
        type != 'no-header' &&
        !userHasPermission('result.super_admin.view') &&
        (js_result.spa_publish != 'yes' ||
          js_result.head_of_school_publish != 'yes' ||
          result_payment == null)
      "
    >
      <div
        class="col-sm-12"
        v-if="
          result_payment == null &&
          !userHasPermission('result.super_admin.view')
        "
      >
        <div class="alert alert-info">
          <h3>Result Payment Notification</h3>
          <div>This action requires platform fee</div>
          <div class="d-flex text-right justify-content-end">
            <div class="mr-auto">
              <button
                class="btn btn-dark"
                @click="$bvModal.show('print-bece-dossier2')"
              >
                <i class="dropdown-icon lnr-inbox"></i>
                Pay Now
              </button>
              <button
                class="btn btn-dark"
                @click="$bvModal.show('transaction-history')"
              >
                <i class="dropdown-icon lnr-inbox"></i>
                Payment History
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="col-sm-12" v-if="js_result.spa_publish != 'yes'">
        <div class="alert alert-warning">
          <h3>SPA Approval Notification</h3>
          <p>
            This Student Report Sheet is not available at the moment due to the
            fact that the SPA have not approved all the scores
          </p>
        </div>
      </div>
      <div class="col-sm-12" v-if="js_result.head_of_school_publish != 'yes'">
        <div class="alert alert-warning">
          <h3>HoS Approval Notification</h3>
          <p>
            This Student Report Sheet is not available at the moment due to the
            fact that the School Head have not Published all the scores
          </p>
        </div>
      </div>
    </div>
    <b-modal
      id="print-bece-dossier2"
      size="md"
      hide-footer
      title="Result Payment Fee"
    >
      <form @submit.prevent="makePayment">
        <div class="card">
          <div class="card-body">
            <div class="col-md-12 mb-2">
              <div class="alert alert-warning">
                <h5><strong>NOTE</strong> This is a paid service</h5>
                <p>
                  You are required to pay a sum
                  <strong>₦{{ check_amount && check_amount.amount }}</strong>
                  per applicant.
                </p>
                <p>click Proceed to Payment to begin process.</p>
              </div>
            </div>
            <button type="submit" class="btn btn-block btn-primary">
              Proceed to Payment
            </button>
            <div class="d-block text-right card-footer col-md-12">
              <button
                type="button"
                class="mr-2 btn btn-link btn-sm"
                @click="closeMeTwo"
              >
                Cancel
              </button>
            </div>
          </div>
        </div>
      </form>
    </b-modal>
    <b-modal
      id="transaction-history"
      size="xl"
      hide-footer
      title="Transaction History"
    >
      <PayHistory
        :my_modal="this.$bvModal"
        :user_id="user_id"
        :session_term_id="session_term_id"
      />
    </b-modal>
  </div>
</template>

<script>
import PrintHeader from "@/Pages/Result/Reportsheet/ResultTemplates/Partials/PrintHeaderInfo";
import vueEasyPrint from "vue-easy-print";
import PayHistory from "./PayHistory";

export default {
  metaInfo() {
    return {
      title: "Student Reportsheet",
    };
  },
  // props: {
  //   registration_id: Number,
  //   type: String,
  // },
  props: [
    "registration_id",
    "type",
    "result_payment",
    "check_amount",
    "user_id",
    "session_term_id",
    "multiple_result_payment",
  ],

  data() {
    return {
      js_result: {
        session_term: {},
      },
      domains: {},
      myKey: 0,
      marks_config: {},
      school_head_signature: "",
      class_teacher_signature: "",
      nextclassname: "",
      current: {},
      days_present: "",
      payment_status: "",
      refresh_key: 0,
    };
  },
  components: {
    PrintHeader,
    "vue-easy-print": vueEasyPrint,
    PayHistory,
  },
  methods: {
    printDemo() {
      //   this.myKey += 1
      this.$refs.easyPrint.print();
    },
    async getResultData() {
      await axios
        .get(
          route("result.client.dossier.student_result_for_ss", {
            registration_id: this.registration_id,
          })
        )
        .then((res) => {
          var subj_category = [];
          if (res.data.status) {
            this.js_result = res.data.data;
            console.log(this.js_result);
            this.domains = res.data.domain;
            this.days_present = res.data.days_present;
            this.marks_config = res.data.mark_config;
            this.school_head_signature = res.data.school_head_signature;
            this.class_teacher_signature = res.data.class_teacher_signature;
            if (this.js_result.session_term.term_id == 3) {
              this.getnextclass(
                this.js_result.class_name,
                this.js_result.division_id
              );
            }
          }
        })
        .catch((err) => {
          // swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.myKey;
        });
    },
    closeMeTwo() {
      this.$bvModal.hide("print-bece-dossier2");
    },
    async getnextclass(classname, divisionId) {
      this.loading = true;
      await axios
        .post(route("result.next_class"), {
          classname: classname,
          div_id: divisionId,
        })
        .then((res) => {
          this.nextclassname = res.data;
          this.loading = false;
        })
        .catch((err) => {
          this.loading = false;
        });
    },
    roundToWhole(num) {
      if (num !== "-") {
        return Math.round(num);
      } else {
        return "-";
      }
    },
    get_total_number_of_days() {
      this.loading = true;
      axios
        .get(
          this.route("core.structure.attendance.get_days_school", {
            registration_id: this.registration_id,
          })
        )
        .then((res) => {
          this.current.days = res.data.data;
        })
        .catch((err) => {
          this.$swal("Error", "Error", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    makePayment() {
      axios
        .post(route("result.client.dossier.create_transaction"), {
          user_id: this.user_id,
          session_term_id: this.session_term_id,
        })
        .then((res) => {
          this.makeSkoolPayPayment(res.data);
        })
        .catch((err) => {
          // this.$swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    payWithAutocredit($data, $this) {
      let request_id = $data.request_id;

      let handler = PayDirect.invoice({
        public_key: $data.public_key,
        order_id: request_id,
        customer: {
          first_name: $data.customer_fname,
          last_name: $data.customer_lname,
          email: $data.customer_email,
          phone: "" + $data.customer_phone + "",
        },
        due_date: "12/30/2016",
        fee_bearer: "merchant",

        items: [
          {
            item: "Result Payment",
            unit_cost: $data.amount,
            revenue_head_code: $data.school_rev_code,
          },
        ],
        callback: function (response) {
          $this.loading = true;
          axios
            .post("result/client/dossier/callback-autocredit", {
              request_id: request_id,
            })
            .then((res) => {
              toastr["success"]("Payment  updated Successfully", "Success");
              $this.preview_bece_result();
            })
            .catch((err) => {})
            .finally(() => {
              $this.loading = false;
            });
        },
        onClose: function () {
          location.reload();
        },
      });
      handler.openIframe();
    },
  },
  mounted() {
    this.getResultData();
    this.get_total_number_of_days();
  },
};
</script>

<style scoped>
.edutams-wrapper {
  display: none;
}
.slant {
  writing-mode: vertical-rl;
  transform: rotate(180deg);
  text-transform: uppercase;
  padding: 30px;
  width: 10px;
}
.slant-td {
  vertical-align: bottom !important;
}
.promotion p {
  font-weight: 700;
  font-size: 16px;
}
.tb {
  border: 2px solid black;
}
.tb2 {
  border: 1px solid #444444 !important;
}

@media print {
  @page {
    margin: 0;
  }
  h4 {
    font-size: 14px !important;
  }
  h6 {
    font-size: 12px !important;
    font-weight: 600;
  }
  .tb {
    font-size: 11px !important;
    color: #222222 !important;
    border: 1px solid #222222 !important;
  }
  .tb2 {
    font-size: 10px !important;
    padding: 2px 5px !important;
    color: #222222 !important;
  }
  .comment-table {
    font-size: 12px !important;
    padding: 2px 5px !important;
  }
  .slant-td {
    width: 5% !important;
  }
  .slant-td2 {
    width: 13% !important;
    font-size: 11px !important;
    color: #222222 !important;
  }
  .slant {
    /* white-space: nowrap; */
    white-space: normal !important;
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    text-transform: uppercase;
    padding: 10px 5px !important;
    width: 5px !important;
    /* overflow-wrap: break-word !important; */
  }
  .subject-heading {
    white-space: normal !important;
    overflow-wrap: break-word !important;
  }
  .edutams-wrapper {
    display: block !important;
  }
  .edutams {
    width: 200px !important;
    height: 50px !important;
  }
  .edutams-wrapper p {
    font-size: 14px;
  }
  .heading {
    position: relative;
  }
}
</style>
