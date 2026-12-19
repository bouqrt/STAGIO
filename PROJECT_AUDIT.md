# STAGIO · High portfolio potential
Laravel MVC, Eloquent, Blade, Alpine and Vite. Students apply to internships and employers review applications. An administrator sees aggregate counts. Dashboard queries live in routes/web.php.
Users own a single entreprise, which owns offres. Candidatures associate users and offres with status and a CV path. Foreign keys cascade on deletion. Verify file cleanup separately.
main be69bf9 plus maintenance dc2c783 provides role middleware and private CV storage with legacy fallback. Review legacy public files before hosting. Exclude historical database dumps from deployment and use synthetic seed data.
The original student dashboard, catalogue and application handler ignored publication state. The catalogue fetched every matching row without filters. Company listings already scoped to the signed-in company. Preserve this constraint across search.
Outstanding review includes duplicate submission races, company validation policy, CV lifecycle, status changes, French localization, responsive navigation, dependency advisories and production storage. Existing tests focus on authentication and profile management. No production sign-off.
