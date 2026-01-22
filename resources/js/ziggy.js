const Ziggy = {
    url: "http://localhost:8000",
    port: 8000,
    defaults: {},
    routes: {
        "sanctum.csrf-cookie": {
            uri: "sanctum/csrf-cookie",
            methods: ["GET", "HEAD"],
        },
        "api.verify": { uri: "api/V1/verify", methods: ["POST"] },
        "api.signOut": { uri: "api/V1/signout", methods: ["GET", "HEAD"] },
        "api.user": { uri: "api/V1/user", methods: ["GET", "HEAD"] },
        "app.auth": { uri: "/", methods: ["GET", "HEAD"] },
        "app.verify": { uri: "verify", methods: ["POST"] },
        dummy: { uri: "dummy", methods: ["GET", "HEAD"] },
        "app.home": { uri: "app", methods: ["GET", "HEAD"] },
        "app.dashboard": { uri: "app/dashboard", methods: ["GET", "HEAD"] },
        "app.dashboard.weather": {
            uri: "app/dashboard/weather",
            methods: ["GET", "HEAD"],
        },
        "app.search": {
            uri: "app/search/{keyword}",
            methods: ["GET", "HEAD"],
            parameters: ["keyword"],
        },
        "app.user-notification": {
            uri: "app/user-notification/{userId}/{page}/{lastDate?}",
            methods: ["GET", "HEAD"],
            parameters: ["userId", "page", "lastDate"],
        },
        "app.fuel-type.index": {
            uri: "app/fuel-type",
            methods: ["GET", "HEAD"],
        },
        "app.fuel-type.fetch": {
            uri: "app/fuel-type/fetch",
            methods: ["POST"],
        },
        "app.fuel-type.find": {
            uri: "app/fuel-type/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.fuel-type.store": {
            uri: "app/fuel-type/store",
            methods: ["POST"],
        },
        "app.fuel-type.update": {
            uri: "app/fuel-type/update",
            methods: ["POST"],
        },
        "app.fuel-type.delete": {
            uri: "app/fuel-type/delete",
            methods: ["POST"],
        },
        "app.location.index": { uri: "app/location", methods: ["GET", "HEAD"] },
        "app.location.fetch": { uri: "app/location/fetch", methods: ["POST"] },
        "app.location.find": {
            uri: "app/location/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.location.store": { uri: "app/location/store", methods: ["POST"] },
        "app.location.update": {
            uri: "app/location/update",
            methods: ["POST"],
        },
        "app.location.delete": {
            uri: "app/location/delete",
            methods: ["POST"],
        },
        "app.vehicle-merk.index": {
            uri: "app/vehicle-merk",
            methods: ["GET", "HEAD"],
        },
        "app.vehicle-merk.fetch": {
            uri: "app/vehicle-merk/fetch",
            methods: ["POST"],
        },
        "app.vehicle-merk.find": {
            uri: "app/vehicle-merk/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.vehicle-merk.store": {
            uri: "app/vehicle-merk/store",
            methods: ["POST"],
        },
        "app.vehicle-merk.update": {
            uri: "app/vehicle-merk/update",
            methods: ["POST"],
        },
        "app.vehicle-merk.delete": {
            uri: "app/vehicle-merk/delete",
            methods: ["POST"],
        },
        "app.vehicle-type.index": {
            uri: "app/vehicle-type",
            methods: ["GET", "HEAD"],
        },
        "app.vehicle-type.fetch": {
            uri: "app/vehicle-type/fetch",
            methods: ["POST"],
        },
        "app.vehicle-type.find": {
            uri: "app/vehicle-type/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.vehicle-type.store": {
            uri: "app/vehicle-type/store",
            methods: ["POST"],
        },
        "app.vehicle-type.update": {
            uri: "app/vehicle-type/update",
            methods: ["POST"],
        },
        "app.vehicle-type.delete": {
            uri: "app/vehicle-type/delete",
            methods: ["POST"],
        },
        "app.vehicle-model.index": {
            uri: "app/vehicle-model",
            methods: ["GET", "HEAD"],
        },
        "app.vehicle-model.fetch": {
            uri: "app/vehicle-model/fetch",
            methods: ["POST"],
        },
        "app.vehicle-model.find": {
            uri: "app/vehicle-model/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.vehicle-model.store": {
            uri: "app/vehicle-model/store",
            methods: ["POST"],
        },
        "app.vehicle-model.update": {
            uri: "app/vehicle-model/update",
            methods: ["POST"],
        },
        "app.vehicle-model.delete": {
            uri: "app/vehicle-model/delete",
            methods: ["POST"],
        },
        "app.vehicle.index": { uri: "app/vehicle", methods: ["GET", "HEAD"] },
        "app.vehicle.fetch": { uri: "app/vehicle/fetch", methods: ["POST"] },
        "app.vehicle.find": {
            uri: "app/vehicle/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.vehicle.store": { uri: "app/vehicle/store", methods: ["POST"] },
        "app.vehicle.update": { uri: "app/vehicle/update", methods: ["POST"] },
        "app.vehicle.delete": { uri: "app/vehicle/delete", methods: ["POST"] },
        "app.vendor.index": { uri: "app/vendor", methods: ["GET", "HEAD"] },
        "app.vendor.fetch": { uri: "app/vendor/fetch", methods: ["POST"] },
        "app.vendor.find": {
            uri: "app/vendor/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.vendor.store": { uri: "app/vendor/store", methods: ["POST"] },
        "app.vendor.update": { uri: "app/vendor/update", methods: ["POST"] },
        "app.vendor.delete": { uri: "app/vendor/delete", methods: ["POST"] },
        "app.work-unit.index": {
            uri: "app/work-unit",
            methods: ["GET", "HEAD"],
        },
        "app.work-unit.fetch": {
            uri: "app/work-unit/fetch",
            methods: ["POST"],
        },
        "app.work-unit.find": {
            uri: "app/work-unit/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.work-unit.store": {
            uri: "app/work-unit/store",
            methods: ["POST"],
        },
        "app.work-unit.update": {
            uri: "app/work-unit/update",
            methods: ["POST"],
        },
        "app.work-unit.delete": {
            uri: "app/work-unit/delete",
            methods: ["POST"],
        },
        "app.vehicle-rent.index": {
            uri: "app/vehicle-rent",
            methods: ["GET", "HEAD"],
        },
        "app.vehicle-rent.fetch": {
            uri: "app/vehicle-rent/fetch",
            methods: ["POST"],
        },
        "app.vehicle-rent.find": {
            uri: "app/vehicle-rent/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.vehicle-rent.store": {
            uri: "app/vehicle-rent/store",
            methods: ["POST"],
        },
        "app.vehicle-rent.update": {
            uri: "app/vehicle-rent/update",
            methods: ["POST"],
        },
        "app.vehicle-rent.delete": {
            uri: "app/vehicle-rent/delete",
            methods: ["POST"],
        },
        "app.user.index": { uri: "app/user", methods: ["GET", "HEAD"] },
        "app.user.fetch": { uri: "app/user/fetch", methods: ["POST"] },
        "app.user.find": {
            uri: "app/user/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.user.store": { uri: "app/user/store", methods: ["POST"] },
        "app.user.update": { uri: "app/user/update", methods: ["POST"] },
        "app.user.delete": { uri: "app/user/delete", methods: ["POST"] },
        "app.permission.index": {
            uri: "app/permission",
            methods: ["GET", "HEAD"],
        },
        "app.permission.fetch": {
            uri: "app/permission/fetch",
            methods: ["POST"],
        },
        "app.permission.find": {
            uri: "app/permission/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.permission.store": {
            uri: "app/permission/store",
            methods: ["POST"],
        },
        "app.permission.update": {
            uri: "app/permission/update",
            methods: ["POST"],
        },
        "app.permission.delete": {
            uri: "app/permission/delete",
            methods: ["POST"],
        },
        "app.role.index": { uri: "app/role", methods: ["GET", "HEAD"] },
        "app.role.fetch": { uri: "app/role/fetch", methods: ["POST"] },
        "app.role.permission.fetch": {
            uri: "app/role/permission/fetch",
            methods: ["POST"],
        },
        "app.role.find": {
            uri: "app/role/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.role.permission.find": {
            uri: "app/role/permission/find/{id}",
            methods: ["GET", "HEAD"],
            parameters: ["id"],
        },
        "app.role.store": { uri: "app/role/store", methods: ["POST"] },
        "app.role.update": { uri: "app/role/update", methods: ["POST"] },
        "app.role.assign-permission": {
            uri: "app/role/assign-permission",
            methods: ["POST"],
        },
        "app.role.delete": { uri: "app/role/delete", methods: ["POST"] },
        "app.signOut": { uri: "signout", methods: ["GET", "HEAD"] },
        "storage.local": {
            uri: "storage/{path}",
            methods: ["GET", "HEAD"],
            wheres: { path: ".*" },
            parameters: ["path"],
        },
    },
};
if (typeof window !== "undefined" && typeof window.Ziggy !== "undefined") {
    Object.assign(Ziggy.routes, window.Ziggy.routes);
}
export { Ziggy };
