<template>
  <div class="min-h-screen bg-[#070605] text-white">
    <!-- LOGIN VIEW -->
    <div
      v-if="!token"
      class="min-h-screen flex items-center justify-center px-4 py-10 relative overflow-hidden"
    >
      <div
        class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 w-[520px] h-[280px] rounded-full bg-[#D4AF37]/10 blur-[100px]"
      ></div>

      <div
        class="relative z-10 w-full max-w-md rounded-3xl bg-[#110E0A] border border-[#C8A24A]/35 p-7 sm:p-8 shadow-[0_24px_80px_rgba(0,0,0,0.85)]"
      >
        <BrandHeader compact />

        <div class="mt-4 text-center">
          <h1 class="text-xl font-extrabold text-white">لوحة تحكم الإدارة</h1>
          <p class="mt-1 text-xs text-[#C4B28D]">
            قم بتسجيل الدخول لعرض إحصائيات مبادرة كشك وطن وتصدير النتائج
          </p>
        </div>

        <form class="mt-6 space-y-4" @submit.prevent="handleLogin">
          <div>
            <label class="block text-xs font-bold text-[#E5D3AB] mb-1.5">البريد الإلكتروني</label>
            <input
              v-model="loginForm.email"
              type="email"
              required
              autocomplete="email"
              placeholder="admin@iman.jo"
              class="w-full rounded-xl bg-[#090806] border border-[#C8A24A]/40 focus:border-[#F5DA93] focus:outline-none px-4 py-3 text-sm text-white placeholder-[#6D6048]"
            />
          </div>

          <div>
            <label class="block text-xs font-bold text-[#E5D3AB] mb-1.5">كلمة المرور</label>
            <input
              v-model="loginForm.password"
              type="password"
              required
              autocomplete="current-password"
              placeholder="••••••••"
              class="w-full rounded-xl bg-[#090806] border border-[#C8A24A]/40 focus:border-[#F5DA93] focus:outline-none px-4 py-3 text-sm text-white placeholder-[#6D6048]"
            />
          </div>

          <p
            v-if="loginError"
            class="text-xs font-semibold text-red-300 bg-red-950/50 border border-red-500/35 rounded-xl px-3.5 py-2.5 text-center"
          >
            {{ loginError }}
          </p>

          <button
            type="submit"
            :disabled="loggingIn"
            class="gold-cta-btn w-full py-3.5 rounded-xl font-extrabold text-sm cursor-pointer flex items-center justify-center gap-2"
          >
            <Loader2 v-if="loggingIn" class="w-4 h-4 animate-spin" />
            <span>{{ loggingIn ? 'جاري تسجيل الدخول...' : 'تسجيل الدخول' }}</span>
          </button>
        </form>

        <div class="mt-6 pt-5 border-t border-[#C8A24A]/15 text-center">
          <p class="text-[11px] text-[#9E8E6D] mb-2">بيانات الدخول الافتراضية للتجربة:</p>
          <button
            type="button"
            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg bg-[#1A150D] hover:bg-[#261E12] border border-[#C8A24A]/30 text-xs text-[#F3D58D] transition cursor-pointer"
            @click="fillDemoCredentials"
          >
            <span>admin@iman.jo</span>
            <span class="text-[#7E6E4E]">|</span>
            <span>Admin@123456</span>
          </button>
          <div class="mt-4">
            <router-link
              to="/"
              class="text-xs text-[#C8A24A] hover:text-[#F5DA93] underline underline-offset-4"
            >
              العودة إلى صفحة الاستبيان
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- AUTHENTICATED DASHBOARD -->
    <div v-else class="min-h-screen flex flex-col">
      <!-- Top Header -->
      <header class="sticky top-0 z-30 bg-[#0B0907]/90 backdrop-blur-md border-b border-[#C8A24A]/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-3">
            <BrandHeader variant="mini" />
            <div class="border-r border-[#C8A24A]/25 pr-3">
              <h1 class="text-base sm:text-lg font-extrabold text-white leading-tight">
                لوحة تحكم مبادرة كشك وطن
              </h1>
              <p class="text-xs text-[#B6A47E]">
                مرحباً، {{ adminUser?.name || 'المدير' }}
              </p>
            </div>
          </div>

          <div class="flex items-center gap-2 sm:gap-2.5 flex-wrap">
            <!-- University Filter -->
            <select
              v-if="stats?.demographics?.by_university?.length"
              v-model="selectedUniversity"
              class="rounded-xl bg-[#16120C] border border-[#C8A24A]/35 px-3 py-2 text-xs font-bold text-[#F3D58D] focus:outline-none focus:border-[#F5DA93]"
              @change="onUniversityChange"
            >
              <option value="">جميع الجامعات</option>
              <option
                v-for="u in stats.demographics.by_university"
                :key="u.label"
                :value="u.label"
              >
                {{ u.label }} ({{ u.count }})
              </option>
            </select>

            <router-link
              to="/"
              class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#16120C] hover:bg-[#211B11] border border-[#C8A24A]/25 text-xs font-bold text-[#E9D7AE] transition"
            >
              <ExternalLink class="w-3.5 h-3.5" />
              <span>عرض الاستبيان</span>
            </router-link>

            <button
              type="button"
              :disabled="loadingDashboard"
              class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-[#16120C] hover:bg-[#211B11] border border-[#C8A24A]/25 text-xs font-bold text-[#E9D7AE] transition cursor-pointer"
              @click="refreshAll"
            >
              <RefreshCw class="w-3.5 h-3.5" :class="{ 'animate-spin': loadingDashboard }" />
              <span>تحديث</span>
            </button>

            <button
              type="button"
              :disabled="exporting"
              class="gold-cta-btn inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-extrabold cursor-pointer"
              @click="exportCsv"
            >
              <Download class="w-3.5 h-3.5" />
              <span>{{ exporting ? 'جاري التصدير...' : 'تصدير Excel / CSV' }}</span>
            </button>

            <button
              type="button"
              class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-red-950/40 hover:bg-red-900/50 border border-red-500/30 text-xs font-bold text-red-200 transition cursor-pointer"
              @click="handleLogout"
            >
              <LogOut class="w-3.5 h-3.5" />
              <span>خروج</span>
            </button>
          </div>
        </div>
      </header>

      <!-- Main Content -->
      <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-8">
        <div
          v-if="loadingDashboard && !stats"
          class="py-24 flex flex-col items-center justify-center text-center"
        >
          <div class="w-12 h-12 rounded-full border-2 border-[#C8A24A]/25 border-t-[#F5DA93] animate-spin"></div>
          <p class="mt-4 text-sm text-[#C7B691]">جاري تحميل إحصائيات الاستبيان...</p>
        </div>

        <template v-else-if="stats">
          <!-- KPI Summary Row -->
          <section class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-5">
            <div class="rounded-2xl bg-[#110E0A] border border-[#C8A24A]/30 p-5">
              <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#B9A782]">إجمالي المسجلين</span>
                <Users class="w-5 h-5 text-[#F3D58D]" />
              </div>
              <p class="mt-3 text-3xl font-extrabold gold-text-gradient tabular-nums">
                {{ stats.summary.total_responses }}
              </p>
              <p class="mt-1 text-[11px] text-[#8E7E5F]">
                {{ selectedUniversity ? selectedUniversity : 'مجموع الاستبيانات المكتملة' }}
              </p>
            </div>

            <div class="rounded-2xl bg-[#110E0A] border border-[#C8A24A]/25 p-5">
              <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#B9A782]">الجامعات المشاركة</span>
                <Building2 class="w-5 h-5 text-[#E5BE67]" />
              </div>
              <p class="mt-3 text-3xl font-extrabold text-white tabular-nums">
                {{ stats.summary.universities_count }}
              </p>
              <p class="mt-1 text-[11px] text-[#8E7E5F]">جامعة أردنية مسجلة</p>
            </div>

            <div class="rounded-2xl bg-[#110E0A] border border-[#C8A24A]/25 p-5">
              <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#B9A782]">مشاركات اليوم</span>
                <CalendarCheck class="w-5 h-5 text-emerald-400" />
              </div>
              <p class="mt-3 text-3xl font-extrabold text-white tabular-nums">
                {{ stats.summary.today_responses }}
              </p>
              <p class="mt-1 text-[11px] text-[#8E7E5F]">خلال آخر 24 ساعة</p>
            </div>

            <div class="rounded-2xl bg-[#110E0A] border border-[#C8A24A]/25 p-5">
              <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-[#B9A782]">آخر 7 أيام</span>
                <TrendingUp class="w-5 h-5 text-[#D8B45E]" />
              </div>
              <p class="mt-3 text-3xl font-extrabold text-white tabular-nums">
                {{ stats.summary.week_responses }}
              </p>
              <p class="mt-1 text-[11px] text-[#8E7E5F]">المشاركات الأسبوعية</p>
            </div>
          </section>

          <!-- University & Major Demographics Breakdown -->
          <section class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- By University -->
            <div class="rounded-2xl bg-[#110E0A] border border-[#C8A24A]/25 p-5 shadow-lg">
              <h2 class="text-base font-extrabold text-white mb-1">المسجلون حسب الجامعة</h2>
              <p class="text-xs text-[#9E8E6D] mb-4">انقر على أي جامعة لتصفية الإحصائيات والجدول</p>

              <div v-if="!stats.demographics.by_university.length" class="py-8 text-center text-xs text-[#8E7E5F]">
                لا توجد بيانات جامعات بعد.
              </div>
              <div v-else class="space-y-2.5 max-h-[280px] overflow-y-auto pl-1">
                <button
                  v-for="row in stats.demographics.by_university"
                  :key="row.label"
                  type="button"
                  class="w-full text-right group cursor-pointer"
                  @click="toggleUniversityFilter(row.label)"
                >
                  <div class="flex items-center justify-between text-xs mb-1">
                    <span
                      class="font-bold transition"
                      :class="selectedUniversity === row.label ? 'text-[#F5DA93]' : 'text-[#EDE3CC] group-hover:text-[#F5DA93]'"
                    >
                      {{ row.label }}
                    </span>
                    <span class="font-extrabold text-[#E5BE67] tabular-nums">{{ row.count }}</span>
                  </div>
                  <div class="w-full h-2 rounded-full bg-[#1F1910] overflow-hidden">
                    <div
                      class="h-full rounded-full bg-gradient-to-l from-[#FFF0BE] via-[#E5BE67] to-[#B8862D]"
                      :style="{ width: Math.max(8, Math.round((row.count / maxUniversityCount) * 100)) + '%' }"
                    ></div>
                  </div>
                </button>
              </div>
            </div>

            <!-- By Faculty & Major -->
            <div class="rounded-2xl bg-[#110E0A] border border-[#C8A24A]/25 p-5 shadow-lg">
              <h2 class="text-base font-extrabold text-white mb-1">التخصصات والكليات الأكثر تسجيلاً</h2>
              <p class="text-xs text-[#9E8E6D] mb-4">أعلى 10 كليات وتخصصات بين الطلبة المسجلين</p>

              <div v-if="!stats.demographics.by_major.length" class="py-8 text-center text-xs text-[#8E7E5F]">
                لا توجد بيانات تخصصات بعد.
              </div>
              <div v-else class="space-y-2.5 max-h-[280px] overflow-y-auto pl-1">
                <div v-for="row in stats.demographics.by_major" :key="row.label">
                  <div class="flex items-center justify-between text-xs mb-1">
                    <span class="font-semibold text-[#EDE3CC]">{{ row.label }}</span>
                    <span class="font-extrabold text-[#E5BE67] tabular-nums">{{ row.count }}</span>
                  </div>
                  <div class="w-full h-2 rounded-full bg-[#1F1910] overflow-hidden">
                    <div
                      class="h-full rounded-full bg-gradient-to-l from-[#D8B45E] to-[#8F6B24]"
                      :style="{ width: Math.max(8, Math.round((row.count / maxMajorCount) * 100)) + '%' }"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- Charts Section: Choice Questions (Single + Multiple) -->
          <section>
            <div class="flex items-center justify-between mb-4">
              <div>
                <h2 class="text-lg font-extrabold text-white">تحليل الاحتياجات والدورات والمهارات الأكثر طلباً</h2>
                <p class="text-xs text-[#A89673]">رسم بياني تفصيلي لكل سؤال من أسئلة المبادرة</p>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
              <QuestionChartCard
                v-for="(q, idx) in choiceQuestions"
                :key="q.id"
                :question="q"
                :chart-type="q.type === 'single_choice' && q.options.length <= 3 ? 'doughnut' : 'bar'"
              />

              <!-- Free Text Notes Card -->
              <div
                v-if="textQuestion"
                class="rounded-2xl bg-[#110E0A] border border-[#C8A24A]/25 p-5 flex flex-col shadow-lg md:col-span-2"
              >
                <div class="flex items-start justify-between gap-3 mb-4">
                  <div class="flex items-center gap-2.5">
                    <span
                      class="w-7 h-7 rounded-lg bg-[#D4AF37]/15 border border-[#C8A24A]/40 text-[#F5DA93] text-xs font-extrabold flex items-center justify-center shrink-0"
                    >
                      {{ textQuestion.order }}
                    </span>
                    <h3 class="text-sm sm:text-base font-bold text-white leading-snug">
                      {{ textQuestion.text }}
                    </h3>
                  </div>
                  <span class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-[#1C160C] text-[#D8BE82] shrink-0">
                    {{ textQuestion.answered_count }} ملاحظة
                  </span>
                </div>

                <div
                  v-if="textQuestion.text_answers.length === 0"
                  class="flex-1 flex items-center justify-center text-sm text-[#8F7F60] py-10"
                >
                  لا توجد ملاحظات نصية مسجلة حتى الآن.
                </div>

                <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-2.5 max-h-[340px] overflow-y-auto pl-1">
                  <div
                    v-for="note in textQuestion.text_answers"
                    :key="note.id"
                    class="rounded-xl bg-[#0A0806] border border-[#C8A24A]/18 p-3.5"
                  >
                    <p class="text-xs sm:text-sm text-[#EFE6D2] leading-relaxed">
                      {{ note.text }}
                    </p>
                    <div class="mt-2 flex items-center justify-between text-[11px] text-[#8E7D5D]">
                      <span>{{ note.student_name || ('رد #' + note.response_id) }} — {{ note.university_name || '' }}</span>
                      <span>{{ formatDate(note.submitted_at) }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- Full Responses Table -->
          <section class="rounded-2xl bg-[#110E0A] border border-[#C8A24A]/25 overflow-hidden shadow-lg">
            <div class="p-5 border-b border-[#C8A24A]/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <h2 class="text-lg font-extrabold text-white">قاعدة بيانات الطلبة المسجلين</h2>
                <p class="text-xs text-[#A89673]">
                  عرض تفصيلي لبيانات الطلبة وإجاباتهم ({{ responsesMeta.total }} طالب)
                </p>
              </div>

              <div class="flex items-center gap-2.5">
                <div class="relative w-full sm:w-72">
                  <Search class="w-4 h-4 text-[#9E8E6D] absolute right-3 top-1/2 -translate-y-1/2" />
                  <input
                    v-model="searchQuery"
                    type="text"
                    placeholder="بحث بالاسم، الجامعة، التخصص، أو الإجابة..."
                    class="w-full rounded-xl bg-[#090806] border border-[#C8A24A]/35 focus:border-[#F5DA93] focus:outline-none pr-9 pl-3 py-2 text-xs text-white placeholder-[#7B6D52]"
                    @input="debouncedSearch"
                  />
                </div>
              </div>
            </div>

            <div class="overflow-x-auto">
              <table class="w-full text-right border-collapse min-w-[1600px]">
                <thead>
                  <tr class="bg-[#18130C] border-b border-[#C8A24A]/20 text-[11px] font-bold text-[#E6C87A]">
                    <th class="py-3.5 px-3 whitespace-nowrap">رمز التأكيد</th>
                    <th class="py-3.5 px-3 whitespace-nowrap">اسم الطالب</th>
                    <th class="py-3.5 px-3 whitespace-nowrap">الرقم الجامعي</th>
                    <th class="py-3.5 px-3 whitespace-nowrap">الجامعة</th>
                    <th class="py-3.5 px-3 whitespace-nowrap">الكلية والتخصص</th>
                    <th class="py-3.5 px-3 whitespace-nowrap">السنة</th>
                    <th class="py-3.5 px-3 whitespace-nowrap">الهاتف</th>
                    <th class="py-3.5 px-3 whitespace-nowrap">البريد الإلكتروني</th>
                    <th class="py-3.5 px-3 whitespace-nowrap">تاريخ التسجيل</th>
                    <th
                      v-for="q in tableQuestions"
                      :key="q.id"
                      class="py-3.5 px-3 min-w-[180px]"
                    >
                      س{{ q.order }}: {{ q.text }}
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-[#C8A24A]/10 text-xs">
                  <tr v-if="loadingTable">
                    <td :colspan="tableQuestions.length + 9" class="py-12 text-center text-[#A89673]">
                      جاري تحميل البيانات...
                    </td>
                  </tr>
                  <tr v-else-if="responsesList.length === 0">
                    <td :colspan="tableQuestions.length + 9" class="py-12 text-center text-[#A89673]">
                      لا توجد مشاركات مطابقة للبحث.
                    </td>
                  </tr>
                  <tr
                    v-else
                    v-for="row in responsesList"
                    :key="row.id"
                    class="hover:bg-[#1B150D]/70 transition-colors"
                  >
                    <td class="py-3 px-3 font-bold text-[#F3D58D] tabular-nums whitespace-nowrap" dir="ltr">
                      {{ row.confirmation_code || ('#' + row.id) }}
                    </td>
                    <td class="py-3 px-3 font-bold text-white whitespace-nowrap">
                      {{ row.student_name || '—' }}
                    </td>
                    <td class="py-3 px-3 text-[#CFC0A0] tabular-nums whitespace-nowrap">
                      {{ row.university_id || '—' }}
                    </td>
                    <td class="py-3 px-3 text-[#F3D58D] whitespace-nowrap">
                      {{ row.university_name || '—' }}
                    </td>
                    <td class="py-3 px-3 text-[#EFE7D5] whitespace-nowrap">
                      {{ row.faculty_major || '—' }}
                    </td>
                    <td class="py-3 px-3 text-[#CFC0A0] whitespace-nowrap">
                      {{ row.academic_year || '—' }}
                    </td>
                    <td class="py-3 px-3 text-[#CFC0A0] tabular-nums whitespace-nowrap" dir="ltr">
                      {{ row.phone || '—' }}
                    </td>
                    <td class="py-3 px-3 text-[#CFC0A0] whitespace-nowrap" dir="ltr">
                      {{ row.email || '—' }}
                    </td>
                    <td class="py-3 px-3 text-[#B9A782] whitespace-nowrap tabular-nums">
                      {{ formatDate(row.submitted_at) }}
                    </td>
                    <td
                      v-for="q in tableQuestions"
                      :key="q.id"
                      class="py-3 px-3 text-[#EFE7D5] max-w-[260px]"
                    >
                      <span class="line-clamp-2 leading-relaxed text-[11.5px]">
                        {{ row.answers[String(q.id)] || '—' }}
                      </span>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div
              v-if="responsesMeta.last_page > 1"
              class="px-5 py-3.5 border-t border-[#C8A24A]/15 flex items-center justify-between text-xs"
            >
              <span class="text-[#A89673]">
                صفحة {{ responsesMeta.current_page }} من {{ responsesMeta.last_page }}
              </span>
              <div class="flex items-center gap-2">
                <button
                  type="button"
                  :disabled="responsesMeta.current_page <= 1"
                  class="px-3 py-1.5 rounded-lg bg-[#18130C] border border-[#C8A24A]/25 text-[#E8D5AA] disabled:opacity-40 cursor-pointer"
                  @click="fetchResponses(responsesMeta.current_page - 1)"
                >
                  السابق
                </button>
                <button
                  type="button"
                  :disabled="responsesMeta.current_page >= responsesMeta.last_page"
                  class="px-3 py-1.5 rounded-lg bg-[#18130C] border border-[#C8A24A]/25 text-[#E8D5AA] disabled:opacity-40 cursor-pointer"
                  @click="fetchResponses(responsesMeta.current_page + 1)"
                >
                  التالي
                </button>
              </div>
            </div>
          </section>
        </template>
      </main>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, reactive, ref } from 'vue';
import {
  Building2,
  CalendarCheck,
  Download,
  ExternalLink,
  Loader2,
  LogOut,
  RefreshCw,
  Search,
  TrendingUp,
  Users,
} from 'lucide-vue-next';
import BrandHeader from '../components/BrandHeader.vue';
import QuestionChartCard from '../components/QuestionChartCard.vue';

const TOKEN_KEY = 'iman_admin_token';

const token = ref(localStorage.getItem(TOKEN_KEY) || '');
const adminUser = ref(null);

const loginForm = reactive({
  email: '',
  password: '',
});
const loggingIn = ref(false);
const loginError = ref('');

const loadingDashboard = ref(false);
const loadingTable = ref(false);
const exporting = ref(false);

const stats = ref(null);
const selectedUniversity = ref('');
const tableQuestions = ref([]);
const responsesList = ref([]);
const responsesMeta = ref({
  current_page: 1,
  last_page: 1,
  per_page: 15,
  total: 0,
});
const searchQuery = ref('');
let searchTimeout = null;

const choiceQuestions = computed(() =>
  (stats.value?.questions || []).filter((q) => q.type === 'single_choice' || q.type === 'multiple_choice')
);
const textQuestion = computed(() =>
  (stats.value?.questions || []).find((q) => q.type === 'text') || null
);

const maxUniversityCount = computed(() =>
  Math.max(1, ...(stats.value?.demographics?.by_university || []).map((r) => r.count))
);
const maxMajorCount = computed(() =>
  Math.max(1, ...(stats.value?.demographics?.by_major || []).map((r) => r.count))
);

function fillDemoCredentials() {
  loginForm.email = 'admin@iman.jo';
  loginForm.password = 'Admin@123456';
  loginError.value = '';
}

function authHeaders() {
  return {
    Accept: 'application/json',
    Authorization: `Bearer ${token.value}`,
  };
}

async function handleLogin() {
  loggingIn.value = true;
  loginError.value = '';
  try {
    const res = await fetch('/v1/admin/login', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        Accept: 'application/json',
      },
      body: JSON.stringify(loginForm),
    });

    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      throw new Error(data?.message || 'فشل تسجيل الدخول. تحقق من البيانات.');
    }

    token.value = data.token;
    adminUser.value = data.user;
    localStorage.setItem(TOKEN_KEY, data.token);
    await refreshAll();
  } catch (err) {
    loginError.value = err?.message || 'حدث خطأ أثناء تسجيل الدخول.';
  } finally {
    loggingIn.value = false;
  }
}

async function handleLogout() {
  try {
    await fetch('/v1/admin/logout', {
      method: 'POST',
      headers: authHeaders(),
    });
  } catch {
    // ignore
  }
  clearSession();
}

function clearSession() {
  token.value = '';
  adminUser.value = null;
  stats.value = null;
  responsesList.value = [];
  selectedUniversity.value = '';
  localStorage.removeItem(TOKEN_KEY);
}

async function fetchStats() {
  const params = new URLSearchParams();
  if (selectedUniversity.value) {
    params.set('university', selectedUniversity.value);
  }
  const qs = params.toString() ? `?${params.toString()}` : '';
  const res = await fetch(`/v1/admin/stats${qs}`, { headers: authHeaders() });
  if (res.status === 401) {
    clearSession();
    return;
  }
  if (!res.ok) throw new Error('تعذر تحميل الإحصائيات.');
  stats.value = await res.json();
}

async function fetchResponses(page = 1) {
  loadingTable.value = true;
  try {
    const params = new URLSearchParams({
      page: String(page),
      per_page: '15',
    });
    if (searchQuery.value.trim()) {
      params.set('search', searchQuery.value.trim());
    }
    if (selectedUniversity.value) {
      params.set('university', selectedUniversity.value);
    }
    const res = await fetch(`/v1/admin/responses?${params.toString()}`, {
      headers: authHeaders(),
    });
    if (res.status === 401) {
      clearSession();
      return;
    }
    const data = await res.json();
    tableQuestions.value = data.questions || [];
    responsesList.value = data.data || [];
    responsesMeta.value = data.meta || responsesMeta.value;
  } finally {
    loadingTable.value = false;
  }
}

async function fetchMe() {
  const res = await fetch('/v1/admin/me', { headers: authHeaders() });
  if (res.status === 401) {
    clearSession();
    return false;
  }
  const data = await res.json();
  adminUser.value = data.user;
  return true;
}

async function refreshAll() {
  if (!token.value) return;
  loadingDashboard.value = true;
  try {
    const ok = await fetchMe();
    if (!ok) return;
    await Promise.all([fetchStats(), fetchResponses(1)]);
  } finally {
    loadingDashboard.value = false;
  }
}

function onUniversityChange() {
  Promise.all([fetchStats(), fetchResponses(1)]);
}

function toggleUniversityFilter(univ) {
  selectedUniversity.value = selectedUniversity.value === univ ? '' : univ;
  onUniversityChange();
}

function debouncedSearch() {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(() => {
    fetchResponses(1);
  }, 300);
}

async function exportCsv() {
  exporting.value = true;
  try {
    const params = new URLSearchParams();
    if (selectedUniversity.value) {
      params.set('university', selectedUniversity.value);
    }
    const qs = params.toString() ? `?${params.toString()}` : '';
    const res = await fetch(`/v1/admin/export${qs}`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
      },
    });
    if (res.status === 401) {
      clearSession();
      return;
    }
    const blob = await res.blob();
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `kushk-watan-survey-responses-${new Date().toISOString().slice(0, 10)}.csv`;
    document.body.appendChild(a);
    a.click();
    a.remove();
    URL.revokeObjectURL(url);
  } finally {
    exporting.value = false;
  }
}

function formatDate(iso) {
  if (!iso) return '—';
  try {
    return new Intl.DateTimeFormat('ar-JO', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    }).format(new Date(iso));
  } catch {
    return iso;
  }
}

onMounted(() => {
  if (token.value) {
    refreshAll();
  }
});
</script>
