<template>
  <div>
    <div class="modal-body">
      <h5 v-if="staff.user">Certificates for {{ staff.user.fname }} {{ staff.user.lname }}</h5>
      <ul class="list-group list-group-flush">
        <li v-if="!hasDocuments" class="list-group-item">No documents uploaded for this staff member.</li>
        
        <li v-if="staff.cv" class="list-group-item d-flex justify-content-between align-items-center">
          <span><i class="fas fa-file-alt mr-2"></i>CV</span>
          <a :href="staff.cv" target="_blank" class="btn btn-sm btn-outline-primary">View/Download</a>
        </li>
        <li v-if="staff.highest_degree" class="list-group-item d-flex justify-content-between align-items-center">
          <span><i class="fas fa-graduation-cap mr-2"></i>Highest Degree</span>
          <a :href="staff.highest_degree" target="_blank" class="btn btn-sm btn-outline-primary">View/Download</a>
        </li>
        <li v-if="staff.employment_letter" class="list-group-item d-flex justify-content-between align-items-center">
           <span><i class="fas fa-file-signature mr-2"></i>Employment Letter</span>
          <a :href="staff.employment_letter" target="_blank" class="btn btn-sm btn-outline-primary">View/Download</a>
        </li>
        <li v-if="staff.previous_work_exprience" class="list-group-item d-flex justify-content-between align-items-center">
          <span><i class="fas fa-briefcase mr-2"></i>Previous Work Experience</span>
          <a :href="staff.previous_work_exprience" target="_blank" class="btn btn-sm btn-outline-primary">View/Download</a>
        </li>
        <li v-if="staff.cac_certificate" class="list-group-item d-flex justify-content-between align-items-center">
           <span><i class="fas fa-certificate mr-2"></i>CAC Certificate</span>
          <a :href="staff.cac_certificate" target="_blank" class="btn btn-sm btn-outline-primary">View/Download</a>
        </li>
        <li v-if="staff.level1_qaa_certificate" class="list-group-item d-flex justify-content-between align-items-center">
          <span><i class="fas fa-certificate mr-2"></i>Level 1 QAA Certificate</span>
          <a :href="staff.level1_qaa_certificate" target="_blank" class="btn btn-sm btn-outline-primary">View/Download</a>
        </li>
        <li v-if="staff.level3_qaa_certificate" class="list-group-item d-flex justify-content-between align-items-center">
          <span><i class="fas fa-certificate mr-2"></i>Level 3 QAA Certificate</span>
          <a :href="staff.level3_qaa_certificate" target="_blank" class="btn btn-sm btn-outline-primary">View/Download</a>
        </li>
        <li v-if="staff.iqam_certificate" class="list-group-item d-flex justify-content-between align-items-center">
          <span><i class="fas fa-certificate mr-2"></i>IQAM Certificate</span>
          <a :href="staff.iqam_certificate" target="_blank" class="btn btn-sm btn-outline-primary">View/Download</a>
        </li>
      </ul>
    </div>
    <div class="modal-footer">
      <button type="button" class="btn btn-secondary" @click="$emit('close')">Close</button>
    </div>
  </div>
</template>

<script>
export default {
  props: ['staff'],
  computed: {
    hasDocuments() {
      const { cv, highest_degree, employment_letter, previous_work_exprience, cac_certificate, level1_qaa_certificate, level3_qaa_certificate, iqam_certificate } = this.staff;
      return cv || highest_degree || employment_letter || previous_work_exprience || cac_certificate || level1_qaa_certificate || level3_qaa_certificate || iqam_certificate;
    }
  }
}
</script>
<style scoped>
.list-group-item i {
    color: #0d6efd;
}
</style> 