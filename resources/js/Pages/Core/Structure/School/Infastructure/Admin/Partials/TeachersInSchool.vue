<template>
  <div class="card">
    <VueElementLoading
      :active="instLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body">
      <div class="row">
        <div class="col-md-12 mb-3"></div>
        <div class="col-md-12">
          <div class="table-responsive">
            <table class="table table-bordered table-striped">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Teacher Details</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(tch, index) in teachers" :key="index">
                  <td>{{ index + 1 }}</td>
                  <td>
                    <div class="widget-content p-0">
                      <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                          <img
                            width="42"
                            height="50"
                            :src="tch.user.image"
                            alt=""
                            class="rounded"
                          />
                        </div>
                        <div class="widget-content-left">
                          <div class="widget-heading">
                            {{
                              tch.user.lname +
                              " " +
                              tch.user.fname +
                              " " +
                              tch.user.mname
                            }}
                          </div>
                          <div class="widget-subheading">
                            {{ tch.user.email }}
                          </div>
                          <div class="widget-subheading">
                            {{ tch.user.phone }}
                          </div>
                        </div>
                        <div class="widget-content-right">
                          <div class="badge badge-danger">
                            {{ tch.user.userid }}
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
    </div>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

export default {
  props: {
    my_modal: Object,
    school: Object,
  },
  components: {
    VueElementLoading,
  },

  data: function () {
    return {
      instLoading: false,
      teachers: {},
    };
  },
  methods: {
    fetchTeacherData(filters = null, url = false) {
      this.instLoading = true;
      let uri = url
        ? url
        : this.route(
            "core.structure.school.infrastructure.admin.teacher_in_school"
          );
      axios
        .post(uri, { filters: { school_id: this.school.school_id } })
        .then((res) => {
          if (res.data.status) {
            this.teachers = res.data.data;
          }
        })
        .catch((err) => {})
        .finally(() => {
          this.instLoading = false;
        });
    },
    closeMe() {
      this.my_modal.hide("teachers_in_school");
    },
  },
  mounted() {
    this.fetchTeacherData();
  },
};
</script>
