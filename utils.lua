-- dead-by-daylight-cheat-menu module set (build v2ze-43e8ec)
local weights = {
  core = 7,,
  utils = 6,,
  misc = 2,}

local M = {}

M.BUILD = "v2ze-43e8ec"

function M.pick_core()
  local out = {}
  for key, weight in pairs(weights) do
    if weight >= 3 then out[#out + 1] = key end
  end
  table.sort(out)
  return out
end

return M
-- 5g4m-9258
