<template>
  <div class="card mt-5">
    <div class="card-header">
      <h5 class="card-title">TEACHERS QUICK LINKS</h5>
    </div>
    <div class="card-body">
      <div class="row">
        <div
          class="col-md-6 mb-3"
          v-if="$page.props.class_teacher_allocation.length > 0"
        >
          <div class="card border">
            <div class="card-body">
              <div class="row align-items-center">
                <div class="col-md-5">
                  <div
                    class="analytics-circle text-white text-center bg-primary font-weight-bold"
                    style="box-sizing: border-box"
                  >
                    <span style="padding-top: 17px; display: inline-block">
                      <i class="fa fa-users fa-2x"></i>
                    </span>
                  </div>
                </div>
                <div class="col-md-7">
                  <div class="analytics-text text-center font-weight-bold">
                    Class Teacher
                    <br />
                    <span>(Role)</span>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mt-3 pr-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'/core/structure/attendance'"
                  >
                    Mark Attendance
                  </inertia-link>
                </div>
                <div class="col-md-6 mt-3 pl-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'/core/structure/registration'"
                  >
                    Register Students
                  </inertia-link>
                </div>
                <div class="col-md-6 mt-3 pr-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'core/structure/attendance/psychomotor-domain'"
                  >
                    Mark Psychomotor
                  </inertia-link>
                </div>
                <div class="col-md-6 mt-3 pl-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'/result/admin/broadsheet2'"
                  >
                    ReportCard Comment
                  </inertia-link>
                </div>
                <div class="col-md-6 mt-3 pr-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'/result/admin/broadsheet2'"
                  >
                    Broad
                    <br />
                    Sheet
                  </inertia-link>
                </div>
                <div class="col-md-6 mt-3 pl-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'/result/admin/summarysheet'"
                  >
                    Summary Sheet
                  </inertia-link>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 mb-3">
          <div class="card border" v-if="$page.props.is_subject_teacher">
            <div class="card-body">
              <div class="row">
                <div class="col-md-5">
                  <div
                    class="analytics-circle text-white text-center bg-primary font-weight-bold"
                    style="box-sizing: border-box"
                  >
                    <span style="padding-top: 17px; display: inline-block">
                      <i class="fa fa-user fa-2x"></i>
                    </span>
                  </div>
                </div>
                <div class="col-md-7">
                  <div class="analytics-text text-center font-weight-bold">
                    Subject Teacher
                    <br />
                    <span>Role</span>
                  </div>
                </div>
                <div class="col-md-6 mt-3 pr-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'/result/admin/uploads'"
                  >
                    Upload
                    <br />
                    Score
                  </inertia-link>
                </div>
                <div class="col-md-6 mt-3 pl-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'/result/reportsheet'"
                  >
                    View Score Sheet
                  </inertia-link>
                </div>
                <div class="col-md-6 mt-3 pr-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'/result/admin/uploads'"
                  >
                    Edit
                    <br />
                    Score
                  </inertia-link>
                </div>
                <div class="col-md-6 mt-3 pl-md-1">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="'/result/reportsheet'"
                  >
                    View Report Card
                  </inertia-link>
                </div>
              </div>
            </div>
          </div>
          <div
            class="card"
            v-if="
              ($page.props.auth.user.teacher.is_school_admin == 'yes' ||
                $page.props.is_current_school_head) &&
              $page.props.auth.school.school_type_id == 1
            "
          >
            <div class="card-body">
              <inertia-link
                class="btn btn-block btn-primary text-white"
                style="font-size: 14px; line-height: 1"
                :href="route('learners_enrollment.screening_test.client.index')"
              >
                MY SCHOOL PLACEMENT
              </inertia-link>
            </div>
          </div>

          <div class="card" v-if="incomplete_profile > 0">
            <div class="card-body">
              <div class="alert alert-danger">
                There are <b>{{ incomplete_profile }}</b> student(s) with
                incomplete record in your
                {{
                  $page.props.class_teacher_allocation.length > 0
                    ? "class(es)"
                    : "school"
                }}.
                <inertia-link
                  class="btn btn-block btn-primary text-white"
                  style="font-size: 14px; line-height: 1"
                  :href="'/core/users/students/uncompleted'"
                >
                  Update Record
                </inertia-link>
              </div>
            </div>
          </div>
          <div class="card">
            <div class="row">
              <div class="col-12">
                <div class="card-body">
                  <inertia-link
                    class="btn btn-block btn-primary text-white"
                    style="font-size: 14px; line-height: 1"
                    :href="route('learners_enrollment.bece.client.index')"
                  >
                    BECE Application
                  </inertia-link>
                  <!-- what i want to do is that if it is primray school and is school admin it should display "mySchool placement" -->
                </div>
              </div>
              <div
                class="col-6"
                v-1f="$page.props.auth.school.school_category == 'private'"
              >
                <div class="card-body">
                  <a
                    class="btn btn-block btn-secondary text-white"
                    style="font-size: 12px; line-height: 1.5"
                    target="_blank"
                    href="/core/structure/school/certificate/create_entry/"
                  >
                    Onboarding Certificate
                  </a>
                  <!-- what i want to do is that if it is primray school and is school admin it should display "mySchool placement" -->
                </div>
              </div>
              <div
                class="col-6"
                v-if="
                  $page?.props?.auth?.school?.school_type_id == 3 ||
                  $page?.props?.auth?.school?.school_type_id == 4
                "
              >
                <div class="card-body">
                  <a
                    class="btn btn-block btn-alternate text-white"
                    style="font-size: 12px; line-height: 1.5"
                    target="_blank"
                    :href="`/wassce-list-certificate/${$page?.props?.auth?.school?.state_lga_id}/${$page?.props?.auth?.school?.school_category}/${$page?.props?.auth?.school?.school_type_id}/${$page?.props?.auth?.school?.id}/${$page?.props?.active_session?.id}`"
                  >
                    WASSCE Certificate
                  </a>
                  <!-- what i want to do is that if it is primray school and is school admin it should display "mySchool placement" -->
                </div>
              </div>
			  <div
                class="col-6"
                v-if="
                  $page?.props?.auth?.school?.school_type_id == 3 ||
                  $page?.props?.auth?.school?.school_type_id == 4
                "
              >
                <div class="card-body">
                  <a
                    class="btn btn-block btn-alternate text-white"
                    style="font-size: 12px; line-height: 1.5"
                    target="_blank"
                    :href="`/neco-list-certificate/${$page?.props?.auth?.school?.id}/${$page?.props?.active_session?.id}`"
                  >
                    NECO Certificate
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      incomplete_profile: 0,
    };
  },
  methods: {
    check_incomplete_profile() {
      axios
        .post(this.route("core.users.students.profile_uncompleted"), {
          school_id: this.$page.props.auth.school.id,
        })
        .then((res) => {
          this.incomplete_profile = res.data;
        })
        .catch((err) => {})
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.check_incomplete_profile();
  },
};
</script>

<style></style>
